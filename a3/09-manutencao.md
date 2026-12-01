# 09 — Manutenção e Evolução do Software

## 1. Objetivo

Apresentar solicitações de mudança relacionadas à manutenção e evolução do Easy!Appointments, classificando cada uma conforme seu tipo, impacto, riscos e esforço estimado. Também justificar a decisão de manutenção mais adequada para o sistema, considerando suas características de software existente e o escopo do projeto.

## 2. Classificação das solicitações de mudança

Foram identificadas cinco solicitações de mudança. As três primeiras (CR-01 a CR-03) tratam de compatibilidade tecnológica, segurança das dependências e qualidade dos testes do módulo Availability. As duas últimas (CR-04 e CR-05) tratam de comportamentos do próprio fluxo de agendamento, constatados na análise de QA e executados em ambiente descartável.

Origem das solicitações: CR-01 a CR-03 vieram das medições do grupo. CR-04 tem relação com uma issue real do projeto original (nº 31, fechada em 2015); CR-05 é achado do grupo e não tem issue verificada no repositório original.

### CR-01 — Remoção de chamadas setAccessible() dos testes

Descrição: Remover ou substituir as chamadas ao método setAccessible() nos testes automatizados, devido às depreciações identificadas na execução com PHP 8.5.

Origem: Resultado da execução dos testes automatizados.

Classificação: Adaptativa.

Justificativa: A alteração busca adaptar o código de testes às mudanças e recomendações da versão mais recente do PHP utilizada no ambiente do projeto.

Arquivos envolvidos:

- AvailabilityTest.php
- CaldavSyncTest.php
- GoogleSyncTest.php

Impacto esperado:

- Redução das depreciações identificadas nos testes.
- Maior compatibilidade com o PHP 8.5.
- Melhoria da manutenção dos testes automatizados.

Riscos: A substituição inadequada pode alterar a forma como os testes acessam métodos ou propriedades. É necessário verificar se o comportamento dos testes permanece correto após a alteração.

Esforço estimado: Baixo.

Decisão: Recomenda-se realizar a alteração e executar novamente a suíte PHPUnit para verificar se os testes continuam funcionando corretamente.

### CR-02 — Análise e correção das vulnerabilidades das dependências frontend

Descrição: Analisar as vulnerabilidades identificadas durante a instalação das dependências frontend e avaliar a atualização dos pacotes afetados.

Origem: Resultado da execução de npm ci, que identificou 3 vulnerabilidades: 1 moderada e 2 altas.

Classificação: Preventiva.

Justificativa: A mudança busca reduzir riscos de segurança relacionados às dependências utilizadas pelo projeto e evitar que componentes vulneráveis permaneçam sem análise.

Arquivos envolvidos:

- package.json
- package-lock.json

Impacto esperado:

- Redução dos riscos associados às dependências vulneráveis.
- Maior segurança no processo de instalação e construção do frontend.
- Possível necessidade de adaptação caso alguma atualização altere o comportamento dos pacotes.

Riscos: Atualizações podem gerar incompatibilidades entre dependências ou afetar a construção do frontend.

Esforço estimado: Médio.

Decisão: Recomenda-se investigar os pacotes apontados pelo npm, avaliar as versões corrigidas e executar novamente a instalação e a construção do frontend antes de integrar as alterações.

### CR-03 — Ampliação da cobertura de testes do módulo Availability

Descrição: Ampliar os testes automatizados relacionados ao cálculo dos horários disponíveis, buscando aumentar a cobertura de linhas da classe Availability.php.

Origem: Resultado da medição de cobertura, que apresentou 24,91% de cobertura de linhas, correspondente a 67 de 269 linhas.

Atualização (30/11/2026): após os PRs #7 e #9, o CI no commit `fd86c5d0` mede 94,80% (255/269 linhas; 7 de 9 métodos) e a meta passou a 80%, valor também usado no quality gate. O texto original desta CR foi mantido para registrar a origem.

Classificação: Preventiva.

Justificativa: A mudança busca identificar possíveis falhas antes que alterações futuras sejam integradas, aumentando a segurança das manutenções no módulo responsável pela disponibilidade de horários.

Arquivos envolvidos:

- Availability.php
- Arquivos de testes relacionados à disponibilidade, incluindo AvailabilityTest.php.

Impacto esperado:

- Aumento da cobertura de testes automatizados.
- Maior segurança em alterações futuras.
- Melhor identificação de comportamentos incorretos no cálculo dos horários disponíveis.

Riscos: A criação de testes inadequados pode validar comportamentos incorretos. É necessário utilizar regras de negócio e resultados esperados coerentes com o funcionamento do sistema.

Esforço estimado: Médio.

Decisão: Recomenda-se ampliar gradualmente os testes e acompanhar a cobertura por meio do relatório Clover e do gate de qualidade. A meta definida no projeto é atingir pelo menos 40% de cobertura de linhas para Availability.php.

### CR-04 — Reserva atômica: impedir sobre-reserva em reservas simultâneas

Descrição: Hoje o fluxo público de reserva checa a disponibilidade e grava o agendamento em dois passos separados, sem transação, trava ou índice único entre eles. Dois clientes que reservam o mesmo horário ao mesmo tempo podem ambos ser aceitos. A mudança deve tornar a checagem e a gravação atômicas.

Origem: Achado de QA, **executado** em ambiente descartável (cópia do commit `8c7a6cc7`, MySQL 8.0 e servidor PHP embutido). Com 2 clientes simultâneos, 10 de 10 horários ficaram com 2 reservas. Com 8 clientes simultâneos, 10 de 10 horários ficaram com 3 a 6 reservas. O controle sequencial rejeitou corretamente o terceiro cliente. O produto declara impedir esse caso (docstring de `Booking.php`, linhas 606 a 622); a checagem está na linha 449 e a gravação na linha 567, e a busca por transação ou trava no código dá zero ocorrências. Issue real relacionada: [nº 31 do projeto original](https://github.com/alextselegidis/easyappointments/issues/31) (2015, fechada), que descreve a mesma corrida. Evidências: `a3/evidencias/agendamento/`.

Classificação: Corretiva.

Arquivos envolvidos:

- [`application/controllers/Booking.php`](https://github.com/Gustavo-dev-port/easyappointments/blob/8c7a6cc713d787dec9b7c1d22a46c76a29754d61/application/controllers/Booking.php#L449) (checagem na linha 449 e gravação na linha 567)
- `application/models/Appointments_model.php` (`has_provider_conflict`, hoje chamado só pelo painel)

Impacto esperado:

- Elimina o duplo agendamento do mesmo prestador na página pública.
- Exige decidir o comportamento para serviços de grupo (`attendants_number` maior que 1) e para "qualquer prestador", que não podem usar uma regra de um agendamento por horário.

Riscos: Alto. A mudança altera o caminho principal de reserva. Uma trava mal escolhida pode bloquear reservas válidas ou degradar o desempenho. Opções a avaliar: transação com trava por prestador e `has_provider_conflict` dentro da trava, ou outra estratégia de exclusão mútua. Um índice único, sozinho, não atende a serviços de grupo.

Esforço estimado: Médio a alto.

Testes de regressão:

- Repetir a corrida controlada com 2 e com 8 clientes, 10 rodadas cada, usando o script `race.py` das evidências. Resultado esperado: exatamente 1 reserva aceita por horário e as demais rejeitadas.
- Repetir o controle sequencial (horário ocupado rejeitado, horário livre aceito).
- Teste de integração de `has_provider_conflict` com banco (hoje não existe).
- Cenários de serviço de grupo e "qualquer prestador" sob concorrência (ainda não executados).
- Suíte PHPUnit e Behat atuais, que devem continuar passando.

Decisão: Recomenda-se tratar como prioridade, porque é o risco R01 (overbooking) do Plano de Testes e hoje nenhum teste o cobre. A correção deve ser feita em PR próprio, com os testes de regressão acima antes do merge. Os testes unitários atuais do `Availability` usam simulações de modelos e não detectam esse problema.

### CR-05 — Regras de cancelamento: quando o horário volta e se o prazo vale no servidor

Descrição: Esclarecer e, se necessário, corrigir duas regras do cancelamento: (a) quando o horário volta a aparecer depois de um cancelamento; (b) se a antecedência mínima (`book_advance_timeout`) vale também no servidor para cancelar e remarcar.

Origem: Achado do grupo, **executado** na mesma cópia descartável. Não há issue verificada no projeto original para estes pontos. Resultados observados:

- Cancelamento pelo cliente (link com hash) apaga a linha do agendamento (`Booking_cancellation.php`, linha 125) e o horário volta no próximo cálculo. Com 2 reservas no mesmo horário, cancelar uma não libera o horário; cancelar as duas libera.
- O status "Cancelled" marcado pela equipe (simulado por SQL) **não** libera o horário: a disponibilidade não lê o status. O produto oferece esse status, mas não há requisito dizendo o que ele deve fazer. Resultado do teste: inconclusivo (CT-06).
- Com `book_advance_timeout` alto, a tela de remarcação exibe o bloqueio, mas o `POST` direto de cancelamento é aceito (HTTP 200) e o agendamento é apagado. Chamando o endpoint de remarcação diretamente, o agendamento também foi movido (para 15/02/2027 10:00, status Booked). O docstring do controlador diz que o prazo vale; o servidor não o aplica.

Classificação: (a) a definir com o grupo (perfectiva se virar regra; hoje não é defeito comprovado); (b) corretiva.

Arquivos envolvidos:

- `application/controllers/Booking_cancellation.php` (cancelamento, linha 125)
- `application/controllers/Booking.php` (remarcação)
- `application/libraries/Availability.php` (a disponibilidade só considera linhas, não o status)

Impacto esperado:

- (b) A regra de prazo passa a valer para quem chama o endpoint diretamente, alinhando o servidor à tela e ao docstring.
- (a) Se "Cancelled" deve liberar o horário, a consulta de disponibilidade e as consultas de conflito precisam ignorar esse status.

Riscos: Médio. Uma mudança em (a) afeta relatórios, painel e sincronizações que dependem do status. Uma mudança em (b) pode impedir cancelamentos que hoje funcionam, e isso deve ser decisão de produto.

Esforço estimado: Baixo a médio.

Testes de regressão:

- Cancelar uma de duas reservas no mesmo horário (horário não volta) e cancelar a segunda (horário volta).
- Cancelar e remarcar dentro e fora da janela de antecedência, pela tela e por chamada direta ao endpoint.
- Marcar "Cancelled" pelo painel e conferir a disponibilidade, depois da decisão sobre (a).
- Limite de 90 dias do `future_booking_limit` (D+89, D+90 e D+91), que já foi verificado e não deve regredir.

Decisão: Falta decidir (1) se "Cancelled" deve ou não liberar o horário e (2) se o prazo de antecedência deve valer para cancelar e remarcar no servidor. Sem essas decisões o resultado esperado fica ambíguo e não deve ser transformado em teste automatizado.

## 3. Resumo das solicitações

| Solicitação | Tipo | Impacto principal | Esforço |
|---|---|---|---|
| CR-01 — Remover setAccessible() | Adaptativa | Compatibilidade com PHP 8.5 e manutenção dos testes | Baixo |
| CR-02 — Analisar vulnerabilidades | Preventiva | Segurança das dependências frontend | Médio |
| CR-03 — Ampliar cobertura de Availability | Preventiva | Confiabilidade e segurança das alterações | Médio |
| CR-04 — Reserva atômica (corrida de reservas) | Corretiva | Elimina duplo agendamento no mesmo horário | Médio a alto |
| CR-05 — Regras de cancelamento | Corretiva (prazo) e a definir (status) | Liberação do horário e prazo de antecedência no servidor | Baixo a médio |

## 4. Decisão sobre a manutenção do sistema legado

Após analisar o contexto do Easy!Appointments, a decisão recomendada é refatorar e modernizar gradualmente o sistema, em vez de substituí-lo.

### Justificativa

O Easy!Appointments já possui uma estrutura funcional de agendamento, com funcionalidades implementadas e um módulo Availability responsável pelo cálculo dos horários disponíveis. O projeto também possui uma base de testes automatizados e ferramentas de análise de qualidade.

A substituição completa do sistema não se justifica no escopo atual, pois exigiria reconstruir funcionalidades existentes, aumentando o esforço, os custos e os riscos de introdução de novos defeitos.

Por outro lado, manter o sistema sem melhorias também não é adequado, considerando os pontos identificados durante a avaliação, como:

- Cobertura de linhas de Availability.php em 24,91%.
- Identificação de 7 depreciações na execução dos testes.
- Identificação de 3 vulnerabilidades nas dependências frontend.
- Necessidade de ampliar a verificação automatizada das regras de disponibilidade.
- Reservas simultâneas do mesmo horário aceitas pelo fluxo público (CR-04), constatado em teste controlado.
- Prazo de antecedência não aplicado no servidor ao cancelar e remarcar, e regra indefinida para o status "Cancelled" (CR-05).
### Estratégia escolhida

Refatoração: melhorar partes do código existente sem alterar o comportamento esperado, priorizando o módulo Availability e seus testes automatizados.

Modernização: adaptar gradualmente componentes e dependências às versões e recomendações tecnológicas utilizadas no ambiente, priorizando compatibilidade, segurança e manutenção.

Substituição: não recomendada neste momento, pois não foram identificadas evidências suficientes de que a estrutura atual seja inviável ou de que a reconstrução completa seja necessária.

## 5. Conclusão

A análise das solicitações de mudança demonstrou a importância de manter o Easy!Appointments atualizado, seguro e com testes suficientes para apoiar futuras alterações.

A estratégia recomendada é a refatoração e modernização gradual, preservando as funcionalidades existentes e priorizando a qualidade do módulo Availability. Essa decisão reduz os riscos de uma substituição desnecessária e permite que as melhorias sejam realizadas de maneira controlada, com acompanhamento por testes automatizados e métricas de qualidade.
