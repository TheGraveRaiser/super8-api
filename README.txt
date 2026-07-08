#  Super 8 Beach Tennis

Sistema Web para gerenciamento de torneios no formato **Super 8 Beach Tennis**, desenvolvido utilizando **HTML, CSS, JavaScript, PHP e JSON**, sem utilização de banco de dados.

---

#  Sobre o Projeto

O Super 8 é um formato de torneio muito utilizado em aulas, clínicas e eventos de Beach Tennis. Nele, 8 participantes disputam partidas ao longo de 7 rodadas, acumulando pontos individualmente.

Este sistema foi desenvolvido para automatizar:

* Cadastro dos participantes
* Geração das rodadas
* Sorteio de duplas
* Registro dos placares
* Cálculo automático da pontuação
* Classificação em tempo real

Toda a persistência de dados é realizada através de arquivos JSON.

---

# 🚀 Tecnologias Utilizadas

### Front-end

* HTML5
* CSS3
* JavaScript

### Back-end

* PHP 8+

### Persistência

* JSON

### Ambiente

* XAMPP
* Apache

---

#  Estrutura do Projeto

```text
super8/
│
├── index.html
│
├── participantes/
│   ├── cadastro.php
│   └── salvar_participantes.php
│
├── configuracao/
│   ├── configuracao.php
│   └── gerar_rodadas.php
│
├── rodadas/
│   ├── rodadas.php
│   └── salvar_placar.php
│
├── classificacao/
│   └── classificacao.php
│
├── utils/
│   ├── json_helper.php
│   ├── pontuacao.php
│   ├── sorteio.php
│   └── reiniciar.php
│
├── css/
│   └── style.css
│
├── js/
│   └── ui.js
│
└── data/
    ├── participantes.json
    └── rodadas.json
```

---

# Funcionalidades

## Cadastro de Participantes

Permite cadastrar exatamente 8 jogadores.

Dados armazenados:

* Nome completo
* Apelido (opcional)

Arquivo utilizado:

```text
data/participantes.json
```

---

## Configuração do Torneio

O organizador pode escolher entre:

###Duplas Rotativas

As duplas são sorteadas a cada rodada.

Características:

* Maior rotatividade de parceiros
* Ranking individual
* Novos confrontos a cada rodada

### Duplas Fixas

As duplas são definidas no início do torneio.

Características:

* Parceiros fixos
* Confrontos organizados automaticamente
* Ranking individual baseado no desempenho

---

## Geração das Rodadas

O sistema gera automaticamente:

* 7 rodadas
* 2 partidas por rodada
* 8 jogadores distribuídos em duas quadras

Arquivo utilizado:

```text
data/rodadas.json
```

---

## Registro de Placares

O organizador pode registrar os resultados das partidas.

Exemplos:

```text
4 x 2
5 x 3
4 x 4
```

Os resultados são salvos automaticamente no JSON.

---

## Sistema de Pontuação

Critério adotado:

| Evento            | Pontos |
| ----------------- | ------ |
| Vitória           | +2     |
| Derrota           | +0     |
| Cada game vencido | +1     |

Exemplo:

```text
Vitória por 4 x 2

2 pontos pela vitória
+
4 pontos pelos games vencidos

Total = 6 pontos
```

---

## Classificação

A tabela exibe:

* Posição
* Jogador
* Partidas jogadas
* Vitórias
* Derrotas
* Games pró
* Games contra
* Saldo de games
* Pontuação total

---

# Critérios de Desempate

Em caso de empate na pontuação:

1. Saldo de games
2. Games pró
3. Ordem de classificação

---

# Dashboard

O sistema apresenta:

* Quantidade de rodadas concluídas
* Progresso do torneio
* Barra visual de andamento
* Controle de rodada atual

```

---

# ⚙️ Instalação

## 1. Instalar o XAMPP

Baixe o XAMPP:

https://www.apachefriends.org/pt_br/index.html

---

## 2. Copiar o Projeto

Mover a pasta:

```text
super8
```

para:

```text
C:\xampp\htdocs\
```

---

## 3. Iniciar o Apache

Abra o XAMPP Control Panel e inicie:

```text
Apache
```

---

## 4. Executar

Abra o navegador:

```text
http://localhost/super8-api
```

ou

```text
http://localhost/super8-api/index.html
```

---

#  Requisitos

* PHP 8 ou superior
* Apache
* Navegador moderno
* XAMPP ou similar

---

#  Responsividade

O sistema foi desenvolvido para funcionar em:

* Computadores
* Notebooks
* Tablets
* Smartphones

---

# ‍ Autor

Projeto acadêmico desenvolvido para gerenciamento de torneios Super 8 Beach Tennis utilizando HTML, CSS, JavaScript, PHP e JSON.

---

#  Licença

Este projeto pode ser utilizado para fins acadêmicos, estudos e demonstrações educacionais.
