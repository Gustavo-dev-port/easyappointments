# Entregável 7 — Estimativa de Esforço e Planejamento

## 1. Objetivo

Este documento apresenta a estimativa de esforço e o planejamento das atividades realizadas pela equipe no projeto A3 do Easy!Appointments.

A estimativa considera o esforço necessário para executar os entregáveis do próprio projeto, e não o tamanho ou esforço de desenvolvimento do software Easy!Appointments.

Foi utilizada a técnica de Story Points, permitindo atribuir pontos às tarefas de acordo com sua complexidade, esforço relativo e dependências.

O planejamento inicial foi realizado em grupo em 18/11/2026 e serviu como referência para organizar as atividades, distribuir responsabilidades e acompanhar a execução.

## 2. Técnica de estimativa utilizada

A equipe adotou Story Points para estimar o esforço relativo das atividades.

Os pontos foram atribuídos considerando:

- Complexidade da atividade.
- Quantidade de trabalho necessária.
- Dificuldade técnica.
- Dependências de outras tarefas.
- Esforço esperado para concluir o entregável.

Foram utilizados os valores 1, 3 e 5 na estimativa inicial:

| Pontos | Interpretação |
|---|---|
| 1 | Baixa complexidade e menor esforço relativo. |
| 3 | Complexidade e esforço intermediários. |
| 5 | Maior complexidade e esforço relativo. |

## 3. Estimativa inicial do projeto

A tabela abaixo preserva o planejamento inicial elaborado pelo grupo.

| ID | Entregável | Tarefa | Responsável | Pontos | Data da estimativa | Dependências |
|---|---|---|---|---|---|---|
| T1 | Plano de qualidade e SQA | Escrever o plano de qualidade (seções 1 a 5). | Julia | 3 | 22/11/2026 | T4, T5 e T7 |
| T2 | Estratégia e plano de testes | Completar a seção 0 dos casos com a massa de dados do Passo 5. | Motta | 3 | 23/11/2026 | T4, T5, T7, T1 e T3 |
| T3 | Testes automatizados (TDD e Gherkin) | Desenvolver os testes automatizados e cenários Gherkin. | Motta e Gustavo | 3 | 23/11/2026 | T4, T5, T7 e T1 |
| T4 | Pipeline com quality gate | Criar o workflow ci.yml (build e PHPUnit). | Gustavo | 5 | 20/11/2026 | Nenhuma |
| T5 | Gestão de configuração | Definir convenções de branch e commit. | Gustavo | 5 | 20/11/2026 | Nenhuma |
| T6 | Métricas | Definir as métricas e as metas. | Julia e Art | 5 | 25/11/2026 | T4, T5, T7 e T2 |
| T7 | Estimativa e planejamento | Fazer a sessão de estimativa em grupo. | Todos | 1 | 18/11/2026 | Nenhuma |
| T8 | Maturidade e melhoria | Avaliar a maturidade do processo. | Julia e Art | 3 | 25/11/2026 | T4, T5, T7 e T6 |
| T9 | Manutenção e evolução | Classificar a mudança (CR-01). | Julia e Art | 3 | 01/12/2026 | T4, T5 e T7 |
| T10 | Experimento de inovação | Decidir a carta de inovação. | Todos | 5 | 01/12/2026 | T4, T5 e T7 |

## 4. Planejamento e dependências

As atividades foram organizadas considerando que algumas entregas dependem da conclusão de outras.

As tarefas T4 e T5 foram planejadas como atividades iniciais, pois a configuração do pipeline e a gestão de configuração dão suporte às demais atividades.

A tarefa T7 corresponde à própria sessão de estimativa e planejamento, realizada em 18/11/2026.

As tarefas T1, T2, T3, T6 e T8 dependem de atividades anteriores para que possam ser executadas ou concluídas adequadamente.

As tarefas T9 e T10 foram planejadas para a etapa final do projeto.

## 5. Acompanhamento da execução

A tabela apresenta o acompanhamento informado pela equipe no planejamento inicial.

| Entregável | Data estimada | Data de conclusão | Situação informada |
|---|---|---|---|
| Plano de qualidade e SQA | 22/11/2026 | Não registrada na tabela inicial | Concluído |
| Estratégia e plano de testes | 23/11/2026 | Não registrada na tabela inicial | Concluído |
| Testes automatizados (TDD e Gherkin) | 23/11/2026 | Não informada | Em desenvolvimento |
| Pipeline com quality gate | 20/11/2026 | Não registrada na tabela inicial | Concluído |
| Gestão de configuração | 20/11/2026 | Não informada | Concluído |
| Métricas | 25/11/2026 | 29/11/2026 | Concluído |
| Estimativa e planejamento | 18/11/2026 | 18/11/2026 | Concluído |
| Maturidade e melhoria | 25/11/2026 | 28/11/2026 | Concluído |
| Manutenção e evolução | 01/12/2026 | 28/11/2026 | Concluído |
| Experimento de inovação | 01/12/2026 | Não informada | Pendente |
| Relatório e slides | 02/12/2026 | Não informada | Pendente |

## 6. Análise de desvio

- Desvio de prazo: diferença entre a data estimada e a data real de conclusão.
- Desvio de esforço: diferença entre o esforço estimado e o esforço efetivamente utilizado.
### 6.1 Tabela de análise de desvio

| Entregável | Data estimada | Data de conclusão | Desvio de prazo | Estimativa (SP) | Esforço realizado (h) | Desvio de esforço |
|---|---|---|---|---|---|---|
| Plano de qualidade e SQA | 22/11/2026 | Não registrada | Não calculável | 3 | Não registrado | Não calculável |
| Estratégia e plano de testes | 23/11/2026 | Não registrada | Não calculável | 3 | Não registrado | Não calculável |
| Testes automatizados (TDD e Gherkin) | 23/11/2026 | Não informada | Não calculável | 3 | Não registrado | Não calculável |
| Pipeline com quality gate | 20/11/2026 | Não registrada | Não calculável | 5 | Não registrado | Não calculável |
| Gestão de configuração | 20/11/2026 | Não informada | Não calculável | 5 | Não registrado | Não calculável |
| Métricas | 25/11/2026 | 29/11/2026 | 4 dias | 5 | Não registrado | Não calculável |
| Estimativa e planejamento | 18/11/2026 | 18/11/2026 | 0 dias | 1 | 1 | 0 |
| Maturidade e melhoria | 25/11/2026 | 28/11/2026 | 3 dias | 3 | Não registrado | Não calculável |
| Manutenção e evolução | 01/12/2026 | 28/11/2026 | -3 dias | 3 | Não registrado | Não calculável |
| Experimento de inovação | 01/12/2026 | Não informada | Não calculável | 5 | Não registrado | Não calculável |
| Relatório e slides | 02/12/2026 | Não informada | Não calculável | 3 | Não registrado | Não calculável |

### 6.2 Interpretação dos desvios

A tarefa T7 foi concluída na mesma data prevista, 18/11/2026, portanto não apresentou desvio de prazo.

Desvios calculáveis com as datas registradas: Métricas (+4 dias), Maturidade e melhoria (+3 dias) e Manutenção e evolução (-3 dias, adiantada). Para os demais entregáveis falta a data real de conclusão; o desvio de esforço só existe para T7, único com horas registradas.

Observações da auditoria de 30/11/2026:

- T8 (Maturidade) depende de T6 (Métricas), mas consta como concluída em 28/11, antes de T6 (29/11). Registrar se T8 usou valores provisórios de T6.
- A conclusão de T6 em 29/11 refere-se ao rascunho; a coluna "Depois" do painel só fica definitiva em 01/12 (PR do E6 em aberto no repositório).
- O escopo de T9 ("Classificar a mudança (CR-01)") ficou menor que o entregável: o E9 passou a ter cinco solicitações (CR-01 a CR-05).

### 6.3 Datas verificáveis no GitHub

Datas de merge dos PRs, para ajudar a preencher as datas reais de conclusão (o grupo deve confirmar a que entregável cada uma corresponde):

| PR | Conteúdo | Merge |
|---|---|---|
| #1 | Prova do gate de cobertura (pipeline) | 19/11/2026 |
| #2 | Análise estática com PHPStan e baseline | 19/11/2026 |
| #3 | Prova do PHPStan (erro proposital) | 20/11/2026 |
| #4 e #5 | README do A3 e modelo de pull request | 22/11/2026 |
| #6 | BookingPolicyValidator com TDD (RN11) | 24/11/2026 |
| #7 | Estratégia de testes (E2) e testes unitários do Availability (E3) | 24/11/2026 |
| #8 | BDD da RN11 com Behat | 24/11/2026 |
| #9 | Cobertura do Availability e meta de 80% no gate | 24/11/2026 |
| #10 | Documentos e evidências dos entregáveis 1 a 5 | 30/11/2026 |

## 7. Conclusão

A estimativa inicial do projeto foi realizada em grupo no dia 18/11/2026, utilizando Story Points para representar o esforço relativo das atividades.

Foram planejados 11 itens, totalizando 39 pontos (T1 a T10 somam 36; o item "Relatório e slides" soma mais 3 pontos e não estava na soma anterior de 36), com definição de responsáveis, datas estimadas e dependências.
