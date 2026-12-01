# Entregável 6 — Métricas e indicadores (A3 — Easy!Appointments)

Squad 04 · Responsáveis: Julia e Art · Prazo: 01/12/2026
Rascunho preparado em 30/11/2026 a partir do enunciado do E6 (6 métricas: 3 de produto e 3 de processo). Planilha complementar: `06-painel-metricas.xlsx`.

> **Como ler:** "Antes" = situação em 22/11 (baseline do projeto). "Depois" = medição de 30/11 sobre `grupo/a3/base` no commit `fd86c5d0` (PR #9). **Reconfirmar em 01/12** e atualizar se algo novo for integrado (por exemplo, o PR #10).

## 1. As 6 métricas

| Tipo | Métrica | Fonte |
|---|---|---|
| Produto | Cobertura de linhas do `Availability.php` | PHPUnit + Xdebug (Clover) |
| Produto | Deprecations da suíte PHP | Saída do PHPUnit |
| Produto | Vulnerabilidades das dependências JavaScript | `npm audit` |
| Processo | Lead time (primeiro commit → merge do PR) | GitHub (PRs) |
| Processo | Cycle time (tarefa aberta → concluída) | Planilha de estimativa (E7) |
| Processo | Tempo do pipeline | GitHub Actions |

## 2. Os 4 campos de cada métrica

| Métrica | Fonte do dado | Meta | Por que essa meta | Decisão que apoia |
|---|---|---|---|---|
| Cobertura do `Availability.php` | `vendor/bin/phpunit --coverage-text` (Xdebug) / Clover do CI | **80%** | O cálculo de horários é o risco principal do produto (RK-02). 80% é a meta do Plano de Testes e já é o limite do quality gate do CI (`META_COBERTURA_AVAILABILITY: 80`). A meta provisória de 40% do E1 foi superada e substituída. | Abaixo da meta: escrever mais testes no módulo antes de seguir com outras mudanças. |
| Deprecations | Saída do PHPUnit | **0** | São 7, todas em código de teste (`setAccessible()` em `AvailabilityTest`, `CaldavSyncTest` e `GoogleSyncTest`), com impacto baixo (CR-01). | Acima da meta: priorizar a CR-01 antes de novas mudanças. |
| Vulnerabilidades | `npm audit` | **0 altas** | 2 das 3 são altas (`brace-expansion` e `source-map-js`); o relatório indica correção disponível por `npm audit fix`. Falta decidir se dá para corrigir sem mexer no código original. | Se não der para corrigir, registrar e justificar a exceção (CR-02). |
| Lead time | Datas dos commits e do merge de cada PR (GitHub) | **≤ 1 dia** | Com 4 pessoas e cerca de 2 semanas, PR parado trava todo mundo. | Acima da meta: revisar mais rápido ou quebrar PRs menores. |
| Cycle time | Planilha de estimativa (E7): data de início e de conclusão por tarefa | **≤ 2 dias** | As tarefas têm no máximo 1 dia de esforço (E7). | Acima da meta: tarefa mal quebrada ou bloqueada; replanejar. |
| Tempo do pipeline | Aba Actions do GitHub (início → fim da execução) | **≤ 5 min** | CI lento desestimula o grupo a rodar a cada PR. | Acima da meta: ativar cache do Composer ou enxugar etapas. |

Metas do grupo que foram **substituídas** pelas do enunciado: lead time ≤ 3 dias (agora ≤ 1 dia) e pipeline ≤ 60 s (agora ≤ 5 min). Se o grupo preferir manter 60 s como alerta interno, basta registrar como meta adicional.

## 3. Painel antes e depois

| Métrica | Tipo | Meta | Antes (22/11) | Depois (30/11, reconfirmar 01/12) | Atingiu? |
|---|---|---|---|---|---|
| Cobertura do `Availability.php` | Produto | ≥ 80% | 24,91% (67/269 linhas) | **94,80% (255/269)** | Sim |
| Deprecations | Produto | 0 | 7 | 7 | Não |
| Vulnerabilidades (`npm`) | Produto | 0 altas | 3 (1 moderada, 2 altas) | 3 (1 moderada, 2 altas) | Não |
| Lead time (primeiro commit → merge) | Processo | ≤ 1 dia | PRs #1–#5: média 4,2 h, mediana 0,3 h, máximo 13,5 h | PRs #6–#9: média 2,4 h, mediana 2,4 h, máximo 3,1 h | Sim |
| Cycle time | Processo | ≤ 2 dias | Não medido | Não medido | Não avaliável |
| Tempo do pipeline | Processo | ≤ 5 min | 51,3 s (17 execuções até 22/11) | 46,5 s (24 execuções de 23/11 a 30/11); máximo 73 s | Sim |

### Explicação por métrica

**Cobertura.** Subiu de 24,91% para 94,80% (métodos cobertos: de 2/9 para 7/9). O valor de 89,59% citado em E8 e nas atas é o do commit `7403ec6` (PR #7); o PR #9 levou a 94,80%, que é o valor do commit atual. Atualizem os documentos. A suíte do CI também cresceu: 204 testes, 296 asserções, 4 ignorados (E8 e atas ainda citam 108/171). Cobertura mede quais linhas rodam, não se os testes detectam erros. O experimento de mutation testing (E10) é o que responde a isso, e o valor entra no painel se for medido.

**Deprecations.** Continuam 7 mesmo com a suíte maior; nenhum teste novo introduziu deprecations. A meta 0 só se cumpre com a CR-01.

**Vulnerabilidades.** O `npm ci` do CI (commit `fd86c5d0`) reporta as mesmas 3. O `npm audit --package-lock-only`, rodado em 30/11 sobre o lockfile da `a3/base`, detalha: `brace-expansion` (alta, ≤1.1.20), `source-map-js` (alta, 1.0.0–1.2.1) e `moment` (moderada, 2.29.2–2.30.1). Todas aparecem com correção disponível por `npm audit fix`. Ainda não foi testado se a correção quebra o `npm run build`; isso é a decisão da CR-02.

**Lead time.** Calculado do `authoredDate` do primeiro commit do PR até o `mergedAt`. O PR #2 (13,5 h) foi o mais lento; o PR #7 (15 commits) levou 3,1 h. Todos os PRs ficaram abaixo de 1 dia. O PR #10 está aberto e não entra na conta.

**Cycle time.** Não é possível calcular: a planilha de estimativa (E7) não tem data de início por tarefa e as datas de conclusão estão como "TBD". Ação: acrescentar a coluna "Início real" e preencher até 01/12 só o que for verificável (por exemplo, pela data do primeiro commit ou da abertura do PR de cada entregável). Sem isso, registrem "não medido" e expliquem; a banca valoriza a análise, não o número perfeito.

**Tempo do pipeline.** Medido como `updatedAt − startedAt` de cada execução do workflow. O valor de 53,08 s (12 execuções) que consta no rascunho anterior vale só para as 12 primeiras execuções.

### Observação (fora das 6 métricas)

A taxa de falha do CI não faz parte das 6 métricas do enunciado, mas o valor mudou: 13 falhas em 41 execuções (31,7%), contra 3 em 12 (25%) citado no E8. Antes de 22/11 foram 4 em 17 (23,5%); depois, 9 em 24 (37,5%). Dessas 13 falhas, 2 foram provas propositais (`a3/prova-gate` e `a3/prova-phpstan`) e 9 ocorreram na branch `feat/entregaveis-2-3-testes` durante a construção do PR #7. Se o grupo mantiver esse indicador, é preciso atualizar o número e explicar essa composição.

## 4. Adaptação do DORA (2 linhas)

Lead time é uma das 4 métricas DORA, mas o projeto não tem ambiente de produção. Usamos o merge do pull request no lugar do deploy e o primeiro commit do PR como início. As demais métricas DORA (frequência de deploy, taxa de falha de mudança e tempo de recuperação) não se aplicam e foram retiradas do painel.

## 5. Evidências

Guardar em `a3/evidencias/` (sem senhas):

| Evidência | Arquivo | Situação |
|---|---|---|
| Saída do PHPUnit com cobertura do commit `fd86c5d0` (204 testes, 94,80%) | `a3/evidencias/metricas/ci-fd86c5d0-trechos.txt` | Trecho extraído do log do CI em 30/11 |
| Saída do `npm audit` detalhada por pacote | `a3/evidencias/metricas/npm-audit-fd86c5d0.txt` | Gerada em 30/11 |
| Lead time por PR e tempo do pipeline por execução | `a3/evidencias/metricas/lead-time-e-pipeline.txt` | Gerada em 30/11 a partir da API do GitHub |
| Print de `phpunit --coverage-text` e de `npm ci` do baseline (22/11) | `a3/evidencias/baseline-local/` (no PR #10) | Existe; depende de o PR #10 ser mesclado |
| Print do `npm audit` e do `phpunit` da coluna "Depois" | A fazer pelo grupo, rodando localmente em 01/12 | Pendente |

Comandos para repetir as medições:

```bash
docker compose -p a3-ea -f compose.a3.yaml exec php-fpm vendor/bin/phpunit --configuration phpunit.xml --coverage-filter application/libraries --coverage-text --coverage-clover coverage/clover.xml
npm audit
gh pr view <N> --repo Gustavo-dev-port/easyappointments --json mergedAt,commits
gh run list --repo Gustavo-dev-port/easyappointments --limit 100 --json conclusion,startedAt,updatedAt,createdAt
```

## 6. Ligação com os outros entregáveis

- **E8 (retrospectivas e OKRs):** atualizar cobertura (94,80%), contagem de testes (204/296) e vulnerabilidades (reavaliadas em 30/11: continuam 3).
- **E9 (manutenção):** a CR-03 cita 24,91% e meta 40%; atualizar. CR-01 e CR-02 continuam abertas.
- **E10 (experimento):** se o mutation testing for medido sobre o `Availability.php`, acrescentar o mutation score ao painel como métrica adicional, citando commit, ferramenta e relatório.
