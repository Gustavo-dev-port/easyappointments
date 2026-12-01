"""Corrida controlada: N clientes sinteticos reservam o MESMO horario/prestador via POST /booking/register.
Uso: race.py <clientes_por_rodada> <rodadas> <data_inicial YYYY-MM-DD> <saida.json> <tag_unica>"""
import sys, json, threading, urllib.request, urllib.error, urllib.parse, datetime
BASE = "http://127.0.0.1:8099/index.php"
n, rounds, d0, out = int(sys.argv[1]), int(sys.argv[2]), sys.argv[3], sys.argv[4]
TAG = sys.argv[5]

def post(path, fields):
    data = urllib.parse.urlencode(fields).encode()
    req = urllib.request.Request(BASE + path, data=data)
    try:
        with urllib.request.urlopen(req, timeout=60) as r:
            return r.status, r.read().decode()[:300]
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode()[:300]
    except Exception as e:
        return 0, str(e)[:300]

def fields(i, rnd, start):
    end = (datetime.datetime.fromisoformat(start) + datetime.timedelta(minutes=30)).strftime("%Y-%m-%d %H:%M:%S")
    return {"post_data[appointment][start_datetime]": start, "post_data[appointment][end_datetime]": end, "post_data[appointment][id_users_provider]": "2",
            "post_data[appointment][id_services]": "1", "post_data[appointment][notes]": "",
            "post_data[customer][first_name]": f"Cli{TAG}{rnd}x{i}", "post_data[customer][last_name]": "Sintetico",
            "post_data[customer][email]": f"cli{TAG}{rnd}x{i}@example.invalid", "post_data[customer][phone_number]": f"1199{rnd:02d}{i:04d}",
            "post_data[manage_mode]": "false"}

slots = ["09:00","09:30","10:00","10:30","11:00","11:30","12:00","12:30","13:00","13:30","14:00","15:00","15:30","16:00"]
results = []
day = datetime.date.fromisoformat(d0)
for rnd in range(rounds):
    while day.weekday() >= 5: day += datetime.timedelta(days=1)
    start = f"{day.isoformat()} {slots[rnd % len(slots)]}:00"
    if rnd % len(slots) == len(slots) - 1: day += datetime.timedelta(days=1)
    barrier = threading.Barrier(n); resp = [None]*n
    def w(i):
        barrier.wait(); resp[i] = post("/booking/register", fields(i, rnd, start))
    ts = [threading.Thread(target=w, args=(i,)) for i in range(n)]
    [t.start() for t in ts]; [t.join() for t in ts]
    results.append({"rodada": rnd, "slot": start, "http": [r[0] for r in resp], "corpo": [r[1][:120] for r in resp]})
json.dump(results, open(out, "w"), ensure_ascii=False, indent=1)
print("ok", len(results))
