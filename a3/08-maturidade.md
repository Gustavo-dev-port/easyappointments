# Entregável 8 — Diagnóstico de Maturidade e Melhoria do Processo

## 1. Objetivo

Este documento apresenta um diagnóstico simplificado da maturidade do processo de desenvolvimento utilizado pelo Squad 04 durante o projeto A3 do Easy!Appointments.

A análise considera a organização das atividades, o planejamento, o acompanhamento das tarefas, a gestão de configuração, a garantia da qualidade, os testes e o uso de métricas.

Também são apresentadas retrospectivas para identificar pontos positivos, dificuldades e oportunidades de melhoria, além de um roadmap com OKRs voltados à qualidade do produto e do processo.

## 2. Modelo de maturidade utilizado

Foi utilizado o CMMI como referência para avaliar o processo de trabalho do grupo.

O CMMI apresenta cinco níveis de maturidade:

| Nível | Nome | Característica |
|---|---|---|
| 1 | Inicial | Processo pouco previsível, com execução dependente de esforços individuais. |
| 2 | Gerenciado | Atividades planejadas, responsabilidades definidas e acompanhamento básico. |
| 3 | Definido | Processos padronizados e documentados, aplicados de maneira consistente. |
| 4 | Gerenciado quantitativamente | Processos acompanhados por indicadores quantitativos e análise de desempenho. |
| 5 | Em otimização | Melhoria contínua baseada em análise de resultados e prevenção de problemas. |

O diagnóstico é uma avaliação acadêmica simplificada do processo do grupo, não uma certificação ou avaliação oficial do CMMI.

## 3. Mini-diagnóstico do processo do grupo

Foram selecionadas seis áreas do processo que possuem relação direta com a execução do projeto.

| Área avaliada | Evidência do projeto | Nível aproximado | Justificativa |
|---|---|---|---|
| Planejamento e estimativa | Planejamento inicial de 11 tarefas, totalizando 39 Story Points, com responsáveis, datas e dependências, realizado em 18/11/2026. | 2 — Gerenciado | Existe planejamento inicial e distribuição de responsabilidades, mas o acompanhamento de horas e datas reais ainda apresenta lacunas. |
| Monitoramento das atividades | Tabela de acompanhamento com datas estimadas e status dos entregáveis. | 2 — Gerenciado | O grupo acompanha a situação das tarefas, porém nem todas possuem data real de conclusão ou esforço realizado registrado. |
| Gestão de configuração | Repositório GitHub, branch a3/base, histórico de commits e Pull Requests. | 2 — Gerenciado | Há controle de versões e organização das alterações, com integração por Pull Request e registro das mudanças. |
| Garantia da qualidade | Plano de qualidade, auditoria do processo, revisão independente do Availability, PHPStan e pipeline com Quality Gate. | 2 — Gerenciado | Existem práticas e critérios definidos, além de revisão independente documentada. Ainda há pontos de atenção na rastreabilidade completa das evidências. |
| Verificação e validação | PHPUnit com 204 testes e 296 asserções (CI, commit fd86c5d0), testes funcionais e cobertura de 94,80% no Availability. | 2 — Gerenciado | Os testes são executados e existem evidências de validação. A cobertura evoluiu significativamente após os PRs #7 e #9. Cobertura mede linhas executadas, não a capacidade de detectar erros; essa verificação depende do experimento de mutation testing. |
| Medição e análise | Painel de métricas de produto e processo, incluindo cobertura, depreciações, vulnerabilidades, falhas de CI e duração do pipeline. | 2 — Gerenciado | Foram definidos indicadores e metas, mas parte das métricas de processo ainda não possui dados suficientes para análise quantitativa. |

### 3.1 Resultado geral do diagnóstico

O processo do Squad 04 apresenta características próximas ao Nível 2 — Gerenciado, considerando o contexto limitado deste projeto acadêmico.

Essa classificação é justificada pela existência de planejamento, distribuição de responsabilidades, controle de versões, testes automatizados, pipeline, revisão independente e acompanhamento de indicadores.

A equipe também demonstrou evolução nas práticas de qualidade durante o projeto. Um exemplo é o aumento da cobertura de linhas do módulo Availability de 24,91% para 89,59% após o PR #7 e para 94,80% após o PR #9.

Apesar dos avanços, ainda existem oportunidades de melhoria relacionadas ao registro do esforço realizado, ao acompanhamento das tarefas e à consolidação das evidências.

## 4. Retrospectivas do processo

As retrospectivas foram organizadas para avaliar os resultados técnicos e a organização do trabalho, identificando práticas positivas, dificuldades e ações de melhoria para o grupo.

### 4.1 Retrospectiva 1 — Qualidade técnica e integração contínua

Tema: testes automatizados, cobertura, análise estática e pipeline.

Pontos positivos identificados:

- A equipe conseguiu executar a suíte PHPUnit, inicialmente com 95 testes e 140 asserções.
- Foi realizada uma medição específica de cobertura do módulo Availability.
- A análise estática PHPStan apresentou zero erros nos 18 arquivos analisados.
- O pipeline de integração contínua foi configurado e possui registros de execução.
- Foram estabelecidos critérios de qualidade para apoiar a integração das alterações.
- A revisão independente do módulo Availability foi realizada e registrada na ATA 02.
- A integração do PR #7 ampliou a suíte para 108 testes e 171 asserções, sem falhas reportadas. Após o PR #9, o CI registra 204 testes e 296 asserções (4 ignorados).
- A cobertura de linhas de Availability.php aumentou de 24,91% para 89,59% (PR #7) e para 94,80% (PR #9), superando a meta de 80% registrada no plano de testes.

Dificuldades identificadas:

- A cobertura inicial de Availability era de 24,91%, abaixo da meta de 40% estabelecida no planejamento de qualidade.
- Foram registradas 7 depreciações na execução inicial da suíte PHP.
- A auditoria das dependências npm identificou 3 vulnerabilidades, sendo 1 moderada e 2 altas.
- Foram observadas 3 falhas em 12 execuções do pipeline, correspondendo a uma taxa de 25%. Em 30/11/2026 o histórico tem 13 falhas em 41 execuções (31,7%); 2 delas foram provas propositais e 9 ocorreram na branch do PR #7.
- A revisão técnica identificou dois pontos de atenção no comportamento legado: REV-01, relacionado à antecedência mínima, e REV-04, relacionado ao tratamento de datas passadas.

Ações de melhoria:

| Ação | Resultado esperado | Responsável |
|---|---|---|
| Manter e ampliar os testes do Availability. | Preservar a cobertura acima de 80% e garantir testes para alterações críticas. | Responsáveis pelos testes |
| Investigar as depreciações. | Corrigir as depreciações relacionadas às alterações do grupo e evitar novas ocorrências. | Responsáveis pelo código |
| Avaliar as dependências vulneráveis. | Priorizar a correção das vulnerabilidades altas e avaliar os riscos restantes. | Responsável pela configuração |
| Investigar falhas do pipeline. | Reduzir a taxa de falhas da CI para até 10%. | Responsável pelo pipeline |
| Acompanhar as ressalvas da revisão independente. | Manter documentadas as decisões e validações relacionadas a REV-01 e REV-04. | Responsáveis pelo módulo Availability |

### 4.2 Retrospectiva 2 — Planejamento e organização do grupo

Tema: estimativa, distribuição de responsabilidades, acompanhamento e documentação.

Pontos positivos identificados:

- Foi realizada uma sessão de estimativa em grupo em 18/11/2026.
- Foram planejadas 11 tarefas, totalizando 39 Story Points.
- O planejamento registrou responsáveis, datas estimadas e dependências.
- Os integrantes dividiram os entregáveis e organizaram o trabalho no repositório.
- Foram produzidos registros de testes, pipeline e atividades técnicas.
- As revisões e verificações de qualidade passaram a contar com registros documentados.
- A ATA 02 formalizou a revisão independente do módulo Availability.

Dificuldades identificadas:

- Nem todas as tarefas possuem data real de conclusão registrada.
- Não foram consolidadas horas efetivamente trabalhadas por atividade.
- A comparação entre esforço estimado e realizado ficou limitada pela ausência desses registros.
- A rastreabilidade de todas as evidências e atas ainda precisa ser consolidada.
- Algumas métricas de processo ainda não possuem histórico suficiente para comparação.

Ações de melhoria:

| Ação | Resultado esperado | Responsável |
|---|---|---|
| Atualizar o acompanhamento das tarefas. | Todas as tarefas com situação e data de conclusão registradas. | Todos os integrantes |
| Registrar o esforço realizado. | Horas efetivamente trabalhadas registradas por tarefa. | Todos os integrantes |
| Organizar as evidências. | Cada entregável com evidências identificadas e rastreáveis. | Responsáveis pelos entregáveis |
| Realizar e registrar revisões e retrospectivas. | Atas preenchidas e ações acompanhadas. | Responsáveis pelas atividades |
| Acompanhar os indicadores de processo. | Histórico suficiente para avaliar prazos, duração e frequência das entregas. | Responsáveis pelas métricas |

## 5. Roadmap de melhoria

O roadmap apresenta as ações necessárias para melhorar o processo do grupo e a qualidade do software.

| Etapa | Ação de melhoria | Resultado esperado |
|---|---|---|
| Curto prazo | Manter a cobertura de testes do Availability acima de 80%. | Preservar a verificação dos comportamentos críticos. |
| Curto prazo | Consolidar as revisões de código e atas. | Aumentar a rastreabilidade das alterações. |
| Curto prazo | Investigar falhas da CI e vulnerabilidades. | Reduzir riscos técnicos e melhorar a estabilidade. |
| Médio prazo | Registrar horas e datas reais das tarefas. | Melhorar a precisão das estimativas futuras. |
| Médio prazo | Acompanhar Lead Time, Cycle Time, frequência de releases, taxa de falhas e duração do pipeline. | Melhorar a previsibilidade das entregas e o acompanhamento do processo. |
| Médio prazo | Padronizar o registro de evidências e retrospectivas. | Tornar o processo mais consistente e rastreável. |

## 6. OKRs de qualidade

Os OKRs foram definidos para transformar os pontos identificados no diagnóstico em resultados mensuráveis.

### Objetivo 1 — Aumentar e manter a confiabilidade do módulo Availability

| Resultado-chave | Indicador | Meta |
|---|---|---|
| KR1 | Cobertura de linhas do Availability | Manter cobertura igual ou superior a 80%, considerando o resultado atual de 94,80% (commit fd86c5d0). |
| KR2 | Alterações críticas com testes automatizados relacionados | Atingir 100% antes da integração. |
| KR3 | Alterações críticas revisadas por outro integrante | Atingir 100% antes da integração. |

### Objetivo 2 — Melhorar a estabilidade da integração contínua

| Resultado-chave | Indicador | Meta |
|---|---|---|
| KR1 | Taxa de falha do pipeline | Reduzir de 25% (3 em 12 execuções; 31,7% em 30/11) para até 10%. |
| KR2 | Novos erros identificados pelo PHPStan | Manter em zero. |
| KR3 | Vulnerabilidades altas ou críticas nas dependências | Reduzir para zero ou registrar justificativa formal para eventual risco não corrigido. |

### Objetivo 3 — Melhorar a organização e a previsibilidade do processo

| Resultado-chave | Indicador | Meta |
|---|---|---|
| KR1 | Tarefas com responsável, situação e data de conclusão atualizados | Atingir 100%. |
| KR2 | Tarefas com esforço efetivamente registrado nas próximas atividades | Atingir 100%. |
| KR3 | Retrospectivas documentadas e validadas pelo grupo | Realizar e registrar 2 retrospectivas. |

## 7. Acompanhamento dos OKRs

O acompanhamento dos OKRs utiliza os indicadores definidos no painel de métricas do projeto e os registros de execução das atividades.

| Objetivo | Indicador | Valor inicial | Resultado mais recente | Meta | Evidência |
|---|---|---|---|---|---|
| Confiabilidade do Availability | Cobertura de linhas | 24,91% | 94,80% (89,59% após o PR #7) | ≥ 80% | Log do CI no commit fd86c5d0 e execucao-pr7.txt |
| Confiabilidade do Availability | Testes automatizados | 95 testes | 204 testes (108 após o PR #7) | Testes para 100% das alterações críticas | Registros PHPUnit, PRs #7 e #9 |
| Confiabilidade do Availability | Revisões independentes | Sem comprovação inicial | Ata de revisão registrada; REV-01 parcial e REV-04 aberto | 100% das alterações críticas revisadas | Ata de revisão (`a3/atas/`) e PR #7 |
| Estabilidade da CI | Taxa de falhas | 25% (3 em 12) | 31,7% (13 em 41 execuções, 30/11) | ≤ 10% | Histórico do GitHub Actions |
| Estabilidade da CI | Erros PHPStan | 0 | 0 | 0 novos erros | Relatório PHPStan |
| Estabilidade da CI | Vulnerabilidades altas ou críticas | 2 altas | 2 altas (reavaliado em 30/11 com `npm audit`: brace-expansion e source-map-js) | Zero ou justificativa formal | `a3/evidencias/metricas/npm-audit-fd86c5d0.txt` |
| Organização do processo | Tarefas com dados completos | Não consolidado | Não consolidado | 100% | Planilha de estimativa e planejamento |
| Organização do processo | Esforço realizado registrado | Não consolidado | Não consolidado | 100% das próximas atividades | Registros de esforço |
| Organização do processo | Retrospectivas documentadas | Registros em elaboração | 2 registros previstos no planejamento | 2 retrospectivas | Atas de retrospectiva |

Os resultados sem medição posterior permanecem identificados como não consolidados ou não reavaliados. A existência de uma meta não significa que ela já tenha sido atingida.

Quando uma meta não for atingida, a ação correspondente consiste em analisar a causa, registrar a decisão do grupo, definir um responsável e acompanhar o resultado na próxima medição.

## 8. Considerações finais

O diagnóstico indica que o Squad 04 possui práticas de planejamento, controle de versões, testes, integração contínua, revisão independente e medição de qualidade, aproximando-se do Nível 2 — Gerenciado do CMMI no contexto deste projeto acadêmico.

Durante a execução da A3, foram observados avanços importantes na qualidade técnica do módulo Availability. A cobertura de linhas passou de 24,91% para 94,80% (89,59% após o PR #7), enquanto a suíte automatizada evoluiu de 95 testes e 140 asserções para 204 testes e 296 asserções (108 e 171 após o PR #7), sem falhas reportadas após a integração do PR #7.

A revisão independente também contribuiu para identificar e documentar pontos de atenção no código legado, fortalecendo o processo de verificação e validação.

As principais oportunidades de melhoria permanecem relacionadas à estabilidade da integração contínua, ao acompanhamento das dependências, ao registro do esforço realizado e à consolidação da rastreabilidade das evidências.

As retrospectivas, o roadmap e os OKRs estabelecem ações para transformar essas oportunidades em melhorias acompanháveis, contribuindo para a evolução da qualidade do produto e do processo de desenvolvimento.

## 9. Registros relacionados

- a3/07-estimativa.md — Estimativa e planejamento.
- a3/06-metricas.md — Métricas e indicadores de qualidade.
- a3/01-plano-qualidade.md — Plano de qualidade e SQA.
- a3/atas/ata-01-auditoria-processo.md — Auditoria do processo de qualidade.
- a3/atas/ata-02-peer-review-availability.md — Revisão por pares do módulo Availability.
- a3/atas/retrospectiva-01-qualidade-tecnica.md — Retrospectiva de qualidade técnica e integração contínua.
- a3/atas/retrospectiva-02-planejamento.md — Retrospectiva de planejamento e organização do grupo.
- a3/evidencias/ — Evidências das verificações e atividades do projeto.