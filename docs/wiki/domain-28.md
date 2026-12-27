# domain-28

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-verifiche-parte-a.md`

---
title: "Geo · Verifiche parte a"
type: reference
qmd: "Geo Verifiche parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Geo · Verifiche parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [test original](#test-original-f255510354) · `pdf/test-original.md`
- [test output](#test-output-4b360a8f76) · `pdf/test-output.md`
- [test v1](#test-v1-95c7ea486b) · `pdf/test-v1.md`
- [test v2](#test-v2-2a8bf5cf9c) · `pdf/test-v2.md`

<a id="test-original-f255510354"></a>

## test original

Fonte `pdf/test-original.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test original"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test original"
issues: []
discussions: []
status: superseded
superseded_by: test.md
~~~

</details>

# Event Sourcing in Laravel

**Una strategia oltre il CRUD**

Di Brent Roose

**EVENT-SOURCING-LARAVEL.COM | SPATIE**

---
## Introduzione all'Event Sourcing in Laravel

**Un corso pratico per iniziare a utilizzare l'event sourcing in applicazioni di grandi dimensioni.**

Questo libro, pubblicato nel 2021 da Spatie, rappresenta una distillazione delle lezioni apprese dal team Spatie negli ultimi due anni. È stato rivisto da esperti come Freek Van der Herten e Matthias Noback, con design e composizione a cura di Sebastian De Deyne e Willem Van Bockstal.

> **Nota**: Per segnalare errori, contattare info@spatie.be.

---

## Indice dei Contenuti

- **Prefazione**
- **Introduzione**
- **Parte 1: Le Basi**
  - Design Orientato agli Eventi
  - Il Bus degli Eventi
  - Eventi
  - Modellazione del Mondo
  - Memorizzazione e Proiezione degli Eventi
  - Proiettori in Profondità
  - Query sugli Eventi
  - Reattori
  - Radici Aggregate
- **Parte 2: Pattern Avanzati**
  - Gestione dello Stato nelle Radici Aggregate
  - Parziali di Aggregati
  - Macchine a Stati con Parziali di Aggregati
  - Il Bus dei Comandi
  - CQRS
  - Saghe
- **Parte 3: Sfide con l'Event Sourcing**
  - Versionamento degli Eventi
  - Snapshotting
  - Microservizi
  - Event Sourcing Parziale
  - Strategie di Distribuzione
  - Note sull'Event Storming
  - Dettagli degni di Nota

---

## Prefazione

Ti è mai capitato di guardare il tuo vecchio codice e pensare: "Cosa stavo facendo?" Dubito che esista un progetto in cui, dopo alcuni anni, non vorrei cambiare nulla o addirittura ricominciare da capo. Se sia una cosa produttiva da fare è un'altra questione, perché spesso non è la scelta più saggia, ma va bene così. Tuttavia, non riesco a scrollarmi di dosso il desiderio di aver saputo di più "all'epoca".

Ho iniziato a utilizzare questi sentimenti ogni volta che inizio un nuovo progetto. Penso ai progetti precedenti e alle loro difficoltà, cercando di evitarle ora che ho un foglio bianco. Guardando indietro agli ultimi tre progetti che ho fatto (ciascuno della durata di circa due anni), posso vedere come questa strategia abbia funzionato. Ogni nuovo progetto è stato migliore e più rifinito, costruito sulla base delle conoscenze dei precedenti. Dubito che questo processo di apprendimento si fermerà mai: man mano che le mie conoscenze e competenze crescono, sarò in grado di affrontare progetti più complessi, costringendomi a migliorare ulteriormente.

Per me, questo "ciclo di vita delle capacità di uno sviluppatore" – l'apprendimento costante, la crescita e il miglioramento, la scoperta di nuove cose, ancora e ancora – è ciò che rende questo lavoro prezioso.

Questo libro descrive il prossimo passo nel mio viaggio da sviluppatore e mira a insegnare anche a te. Lo considero il successore del mio libro precedente "Laravel Beyond CRUD" — non è necessario leggerlo per seguire questo, e questo libro non rende obsoleto "Laravel Beyond CRUD". Nel libro precedente, il mio collega Freek ha dichiarato: "Non esiste un approccio intrinsecamente giusto o sbagliato".

Posso concordare pienamente con questa affermazione: non esiste un modo giusto o sbagliato. Tuttavia, alcune tecniche potrebbero essere più adatte a progetti specifici, e questo libro esplorerà una di queste tecniche: un modo di progettare progetti con processi molto complessi che li rendono altamente flessibili e sostenibili. Imparerai nuovi modi di pensare al "flusso del programma" e semplificherai ciò che sembra essere processi estremamente complessi.

### Leggere Questo Libro

Tutti gli esempi sono scritti in PHP 8, e la maggior parte di essi sarà nel contesto di un'applicazione Laravel. Tuttavia, non è necessaria alcuna conoscenza preliminare di essi per seguire; puoi applicare gli stessi pattern e principi in qualsiasi progetto o framework.

Che tu abbia già esperienza teorica o pratica con l'event sourcing, o che tu non ne abbia mai sentito parlare, potrai imparare da questo libro. Inizieremo con le basi degli eventi e una mentalità orientata agli eventi, poi introdurremo le fondamenta dell'event sourcing e i pattern che ne derivano, e infine copriremo argomenti più approfonditi.

Quindi, se hai già familiarità con l'event sourcing, potresti scegliere di saltare la prima parte di questo libro o tornarci dopo aver letto gli argomenti più complessi.

### Test

Ogni volta che incontri un blocco come questo, ti mostrerà come testare componenti specifici. In particolare, la prima parte di questo libro si concentrerà su tutti i blocchi costitutivi necessari nel design orientato agli eventi e nell'event sourcing; è in questi capitoli che troverai questi blocchi di test dedicati.

Una funzionalità che useremo spesso quando scriviamo test sono le fabbriche di test. Sembrano così:

```php
CartItemAddedFactory::new()
    ->withProduct(
        ProductFactory::new()->withPrice(10_00)
    )
    ->create(),
```

A differenza delle fabbriche di modelli integrate di Laravel, avremo bisogno di un approccio più generale per costruire oggetti di test che non siano modelli, come gli eventi, ad esempio. Ecco perché useremo queste semplici classi di fabbrica. Se sei interessato a come funzionano, puoi controllare il codice sorgente che accompagna l'applicazione demo.

Tieni presente che il testing è cruciale quando si costruiscono applicazioni orientate agli eventi. So che a volte è allettante saltare i test e tornarci più tardi, quindi ho fatto del mio meglio per mantenere gli esempi il più brevi possibile e direttamente al punto.

Non saltare i test; ti risparmierai un sacco di problemi.

### Applicazione Demo

Insieme a questo corso viene fornita un'app demo: un carrello della spesa. Questo pacchetto è cresciuto per adattarsi alle esigenze di questo libro, ma potrebbe anche essere un punto di partenza per iniziare il tuo nuovo progetto di carrello della spesa reale. Faremo spesso riferimento all'app demo in tutto questo libro, quindi tienila sicuramente a portata di mano.

Riconosco che è impossibile scrivere un carrello della spesa che soddisfi le esigenze di tutti. Basandomi sulla mia esperienza, so che spesso ci sono molti piccoli dettagli e complessità che derivano dall'attività di un cliente, e non avrebbe senso cercare di codificare tutte queste possibilità in un unico pacchetto. Ecco perché, se vuoi usare questo codice come punto di partenza per il tuo nuovo progetto, sei libero di usarlo e modificarlo in qualsiasi modo richiesto dal tuo progetto.

Detto questo, è ora di immergerci. Spero che ti diverta!

---

## Diagramma SVG: Flusso di Event Sourcing

Per comprendere meglio il concetto di event sourcing, ecco un diagramma che illustra il flusso tipico:

```svg
<svg width="800" height="400" xmlns="http://www.w3.org/2000/svg">
  <style>
    .box { fill: #f0f0f0; stroke: #000; stroke-width: 2; }
    .arrow { fill: none; stroke: #000; stroke-width: 2; marker-end: url(#arrowhead); }
    .text { font-family: Arial; font-size: 14px; }
    .title { font-family: Arial; font-size: 18px; font-weight: bold; }
  </style>
  <defs>
    <marker id="arrowhead" markerWidth="10" markerHeight="7" refX="0" refY="3.5" orient="auto">
      <polygon points="0 0, 10 3.5, 0 7" />
    </marker>
  </defs>
  <text x="400" y="30" text-anchor="middle" class="title">Flusso di Event Sourcing</text>
  <rect x="50" y="50" width="150" height="50" class="box" />
  <text x="125" y="75" text-anchor="middle" class="text">Evento Accade</text>
  <rect x="250" y="50" width="150" height="50" class="box" />
  <text x="325" y="75" text-anchor="middle" class="text">Evento Memorizzato</text>
  <rect x="450" y="50" width="150" height="50" class="box" />
  <text x="525" y="75" text-anchor="middle" class="text">Proiettore Aggiorna Modello di Lettura</text>
  <rect x="650" y="50" width="150" height="50" class="box" />
  <text x="725" y="75" text-anchor="middle" class="text">Reattore Gestisce Effetti Collaterali</text>
  <path d="M200,75 L250,75" class="arrow" />
  <path d="M400,75 L450,75" class="arrow" />
  <path d="M600,75 L650,75" class="arrow" />
  <rect x="50" y="150" width="150" height="50" class="box" />
  <text x="125" y="175" text-anchor="middle" class="text">Esempio: Aggiunta Articolo al Carrello</text>
  <rect x="250" y="150" width="150" height="50" class="box" />
  <text x="325" y="175" text-anchor="middle" class="text">Evento 'ArticoloAggiunto' Salvato</text>
  <rect x="450" y="150" width="150" height="50" class="box" />
  <text x="525" y="175" text-anchor="middle" class="text">Aggiornamento Vista Carrello</text>
  <rect x="650" y="150" width="150" height="50" class="box" />
  <text x="725" y="175" text-anchor="middle" class="text">Notifica Magazzino</text>
  <path d="M200,175 L250,175" class="arrow" />
  <path d="M400,175 L450,175" class="arrow" />
  <path d="M600,175 L650,175" class="arrow" />
</svg>
```

Questo diagramma mostra il flusso dell'event sourcing, dove un evento accade, viene memorizzato, poi proiettato in un modello di lettura, e infine gestito da un reattore per effetti collaterali come notifiche. Un esempio pratico è l'aggiunta di un articolo al carrello, che genera un evento, aggiorna la vista del carrello e notifica il magazzino.

---

## Esempio Pratico: Carrello della Spesa

Per illustrare l'applicazione dell'event sourcing, consideriamo un'applicazione demo di un carrello della spesa. Supponiamo che un cliente aggiunga un articolo al carrello:

1. **Evento Generato**: `ArticoloAggiuntoAlCarrello` con dettagli come ID articolo, quantità e prezzo.
2. **Memorizzazione**: Questo evento viene salvato nel database degli eventi.
3. **Proiezione**: Un proiettore aggiorna la vista del carrello per mostrare il nuovo articolo.
4. **Reazione**: Un reattore potrebbe ridurre l'inventario del prodotto e inviare una notifica al cliente.

**Codice Esempio in PHP/Laravel**:

```php
// Definizione dell'evento
class ArticoloAggiuntoAlCarrello {
    public function __construct(
        public string $carrelloUuid,
        public string $articoloId,
        public int $quantita,
        public float $prezzo
    ) {}
}

// Proiettore per aggiornare la vista del carrello
class ProiettoreCarrello {
    public function suArticoloAggiunto(ArticoloAggiuntoAlCarrello $evento, string $carrelloUuid) {
        Carrello::aggiorna([
            'uuid' => $carrelloUuid,
            'articoli' => $this->calcolaNuoviArticoli($evento),
        ]);
    }
}

// Reattore per gestire l'inventario
class ReattoreInventario {
    public function suArticoloAggiunto(ArticoloAggiuntoAlCarrello $evento) {
        Prodotto::trova($evento->articoloId)->decrementaInventario($evento->quantita);
    }
}
```

Questo esempio mostra come un singolo evento può innescare aggiornamenti multipli e azioni collaterali, mantenendo un registro storico completo di tutte le modifiche.

---

## Conclusione

L'event sourcing offre un approccio potente per gestire la complessità delle applicazioni, specialmente in contesti come il commercio elettronico o, nel nostro caso, applicazioni sanitarie come `<nome progetto>`, dove la tracciabilità e l'auditabilità sono cruciali. Con l'uso di eventi, proiettori e reattori, possiamo costruire sistemi flessibili e mantenibili che registrano ogni cambiamento di stato, facilitando la conformità e l'analisi storica.

Se hai bisogno di ulteriori dettagli su come applicare questi concetti in `<nome progetto>`, fammi sapere!


<a id="test-output-4b360a8f76"></a>

## test output

Fonte `pdf/test-output.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test output"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test output"
issues: []
discussions: []
status: superseded
superseded_by: test-v1.md
~~~

</details>

---
# Pagina 1

EVENT SOURCING
IN LARAVEL

A Beyond CRUD strategy

By Brent Roose

EVENT-SOURCING-LARAVEL.COM | sante |

---

# Pagina 2

EVENT SOURCING
IN LARAVEL BY SPATIE

A hands-on course to start using
event sourcing in large apps.

Brent Roose

---

# Pagina 3

Published 2021 by Spatie.

Reviewers: Freek Van der Herten, Matthias Noback, Stephen Moon, Wouter Brouwers
Design & composition: Sebastian De Deyne, Willem Van Bockstal

This book is a distillation of the lessons learned by the Spatie team the past two years:
Adriaan, Alex, Brent, Jef, Freek, Niels, Rias, Ruben, Sebastian, Willem, and Wouter.

Version 12a70f4-1
To report errors, please send a note to info@spatie.be.

Created in Belgium.

---

# Pagina 4

TABLE OF CONTENTS

Preface ....................... 00000 r eee rrerr eee ere re ce ce riore resize nice o seniee 4
Introduction ....................000ccccceeerer ere ee eee ecco size ze zeri ze nenenene 8
Part 1: The Basics ....................c 000000 eee erreee ee zeri ceci ci rie neoeee 17
1. Event Driven Design ...............0 00 18
2. The Event BUS ................0 LL 28
3. EVENTS L....... eee e eee eee cere ee eee n eee eee een neeaee een eneeeaee eee ens 31
4. Modelling the World ..............cccccc cece cee ee eee eeeeeeeeeeeeeeeaeee 37
5. Storing and Projecting Events ........... ccc cece cece eee cee cece cece eee 44
6. Projectors in Depth ................ cece cece cette teen ee eee eee eeeeeeeeeeee 63
7. Event Queries .................. ei 75
8. Reactors ............ i 83
9. Aggregate Roots ..................... 00 95
Part 2: Advanced Patterns ..........................c00000rre e rrerieeeeo 112
10. State Management in Aggregate Roots ........................... 113
11. Aggregate Partials ...................-.-00 0 128
12. State Machines with Aggregate Partials .........................0.... 138
13. The Command BUS .................-L Lee 148
14. O10) SS ii 162
15. Sagas ........... 167
Part 3: Challenges with Event Sourcing ...........................000.. 173
16. Event Versioning ............ cece cece eee e eect eee e teste eee eee eee eee eee 174
17. Snapshotting ..............0 0 185
18. Microservices ................. Le 189
19. Partial Event Sourcing ............0.L eee ee eee eee eee eeeeeeaeeaeeneee 196
20. Deployment Strategies ........ 0... cece cee cee cece cece cece ence eeees 202
21. Notes on Event Storming ...............0 020 208
22. Details Worth Mentioning .............. cece eee eee eee ee eee eee e ee eneees 213

---

# Pagina 5

PREFACE

Do you know the feeling of looking back on your old code and thinking to
yourself, “what was | doing?” | doubt there will ever be a project where |
wouldn't want to change anything after a few years or even start over
again from scratch. Whether that's a productive thing to do is another
matter because often it isn't the wisest choice, but that's OK. Still, | can't
shake the feeling of wishing | knew better “back then”.

I've begun to use those feelings whenever | start a new project. | think
about previous projects and their difficulties, and aim to avoid them now
that | have a clean slate. Looking back on the last three projects I've done
(each taking about two years), | can see how that strategy has worked.
Every new project has been better and more polished, and every new
project has been built on the knowledge of previous ones. | doubt this
learning process will ever stop: when my knowledge and skill grows, I'll be
able to tackle more complex projects, forcing me to improve further.

To me, this “lifecycle of a developer's ability”: the constant learning,
growing and improving, discovering new things, again and again, is what
makes this job worthwhile.

This book describes the next step in my developer's journey and aims to
teach you as well. | consider it the successor to my previous book
“Laravel Beyond CRUD” — you don't need to read it to follow along with
this one, and this book also doesn’t make Laravel Beyond CRUD obsolete.
In the previous book, my colleague Freek stated: “There’s no approach
that is inherently right or wrong”.

---

# Pagina 6

| can wholeheartedly agree with this statement: there's no right or wrong
way. However, some techniques might be better suited for specific
projects, of course, and this book will explore one of those techniques: a
way of designing projects with very complex processes that make them
highly flexible and sustainable. You'll learn new ways of thinking about the
“program flow” and simplify what seems to be extremely complex
processes.

On reading this book

All examples are written in PHP 8, and most of them will be in the context
of a Laravel application. However, you don't need any prior knowledge of
them to follow along; you can apply the same patterns and principles in
any project or framework.

Whether you already have theoretical or practical experience with event
sourcing, or whether you've never even heard of it, you'll be able to learn
from this book. We'll start with the very basics of events and an event-
driven mindset, then we'll introduce the foundations of event sourcing
and the patterns that come with it, and finally, we'll cover in-depth topics.

So if you're already familiar with event sourcing, you could choose to skip
the first part of this book or come back to it after you’ve read the more
complex topics.

TESTING

Whenever you encounter a block like this, it’ll show you how to test
specific components. Specifically, the first part of this book will focus on
all the building blocks needed in event-driven design and event sourcing;
it's those chapters where you'll find these dedicated testing blocks.

---

# Pagina 7

One feature we'll often use when writing tests are test factories. They
look like this:

CartItemAddedFactory::new()
—withProduct(
ProductFactory::new()withPrice(10_00)
)

>create(),

Unlike Laravel’s built-in model factories, we will need a more general
approach to build test objects that aren't models, objects like events, for
example. That's why we'll use these simple factory classes. If you're
interested in how they work, you can check out the source code that
came with the demo application.

Keep in mind that testing is crucial when building event-driven
applications. | know it's sometimes tempting to skip testing and come
back to it later, so I've done my best to keep examples as short as
possible and directly to the point.

Don't skip tests; you'll save yourself a lot of trouble.

Demo app

Bundled with this course comes a demo app: a shopping cart. This
package has grown to fit the needs of this book but could also be a
stepping stone to start your new real-life shopping cart project. We'll
often refer to the demo app throughout this book, so definitely keep it
close by.

---

# Pagina 8

| realise that it is impossible to write a shopping cart that fits everyone's
needs. Based on my own experience, | know that there are often lots of
tiny details and intricacies that come with a client's business, and it
wouldn't make any sense trying to code all of those possibilities in one
package. That's why, if you want to use this code as the starting point for
your new project, you're free to use and change it in whatever way your
project requires.

With all of that being said, it’s time to dive in. | hope you have fun!

---

# Pagina 9

INTRODUCTION

To many developers, event sourcing is a magical beast that's used to
build extremely complex, often distributed projects. And there's good
reason for that: event sourcing is a pattern that forces code to be built in
a way that fits those complex projects exceptionally well.

Words like “modularized”, “distributed”, “scalable” and “versatile”, come to
mind to describe it - characteristics you can't do without if you're building
applications at scale. Think about a popular webshop or a bank, handling
maybe thousands if not millions of transactions per second. Event
sourcing is most often associated with those kinds of projects.

And thus, event sourcing is rarely ever used in smaller projects: the ones
many developers deal with, the ones many of my regular blog readers
work on daily. | think this is because of a fundamental mistake of what we
think event sourcing is.

---

# Pagina 10

When | discuss event sourcing, people often assume that it comes with
significant overhead and that that overhead isn't justified in smaller
projects. They say that there's some pivot point, determined by the scope
of the project, where event sourcing reduces costs, while in smaller
projects, it would introduce a cost overhead.

9
S
È

Event Sourcing
at
N

SS
x
~
> Pivot Point

Cost

Scope

And, of course, this is an oversimplification, but it visualizes the argument

very well; we should only use event sourcing in projects where we're sure
it'll be worth it.

The problem with this statement is that it doesn’t talk about just event
sourcing. It talks about event sourcing with all its associated patterns:
aggregates, sagas, snapshots, serialization, versioning, commands etc.

---

# Pagina 11

This is why I'd say our graph should look something more like this:

x
&

Event Sourcing
+ aggregates
+ sagas
+ snapshots
+ versioning
+

Cost

Scope

But does it even make sense to use event sourcing without the patterns

that build on top it? There’s a good reason why those patterns exist.
Those are the questions | want to answer today.

---

# Pagina 12

Here's Martin Fowler's vision on what event sourcing is:

We can query an application's state to find out the current state of the
world, and this answers many questions. However, there are times when
we don’t just want to see where we are, we also want to know how we
got there.

Event Sourcing ensures that all changes to application state are stored as
a sequence of events. Not just can we query these events, we can also
use the event log to reconstruct past states, and as a foundation to
automatically adjust the state to cope with retroactive changes.

The fundamental idea of Event Sourcing is that of ensuring every change
to the state of an application is captured in an event object, and that
these event objects are themselves stored in the sequence they were
applied for the same lifetime as the application state itself.

In other words: event sourcing is about storing changes instead of their
result. It's those changes that make up the final state of a project.

With event sourcing, the question of “is a cart checked out” should be
answered by looking at the events that happened related to that cart and
not by looking at a cart's status.

---

# Pagina 13

That sounds like overhead indeed, so what are the benefits of such an
approach? Fowler lists three:

e Complete Rebuild: the application’s state can be thrown away and
rebuilt only by looking at events. This gives lots of flexibility when you
know changes to the program flow or data structure will happen in the
future — l’Il give an example of this later in this post, so don't worry if it
sounds a bit abstract for now.

¢ Temporal Query: you can actually query events themselves to see
what happened in the past. There's not just the end result of what
happened); there's also the log of events themselves.

e Event Replay: if you want to, you can make changes to the event log to
correct mistakes and replay events from that point on to rebuild a
correct application state.

There's one important thing missing in Fowler's list though: events model
time extremely well. They are much closer to how we humans perceive
the world than CRUD is.

Think of some process in your daily life. It could be your morning routine,
it could be you doing groceries, maybe you attended a class or had a
meeting at work; anything goes, as long as there were several steps
involved.

Now try to explain that process in as much detail as possible. I'll take the
morning routine as an example:

e | get up at 5 AM

e | brush my teeth — dental hygiene is important
e | get dressed

e | go downstairs to make a coffee

e | go to my home office (with my coffee)

e Next, | read up on e-mails

| start writing this book

e

---

# Pagina 14

Thinking with events comes naturally to us, much more naturally than
having a table containing the state of what's happening right now, as with
a CRUD approach.

If you can discover a “flow of time” in something as mundane as my
morning routine, what about any process for our client projects? Making
bookings, sending invoices, managing inventories, you name it; “time” is
very often a crucial aspect, and CRUD isn’t all that good in managing it
since it only shows the current state.

I'm going to give you an example of how extremely simple event sourcing
can be, without the need for any framework or infrastructure, and where
there's no overhead compared to CRUD. In fact, there's less.

| have a blog, and | use Google Analytics to track visitors, page views, etc.
anonymously. Of course, | know Google isn’t the most privacy-focused, so
| was tinkering with alternatives. One day | wondered if, instead of relying

on client-side tracking, | could simply rely on my server logs to determine

how many pages were visited.

So, | wrote a little script that monitors my NGINX access log; it filters out
traffic like bots, crawlers etc., and stores each visit as a line in a database
table. Such a visit has some data associated with it: the URL, the
timestamp, the user agent, etc.

And that’s it.

Oh, were you expecting more? Well, | did end up writing a little more code
to make my life easier. Essentially, what we have here already is event
sourcing. | keep a chronological log of everything that happened in my
application, and | can use SQL queries to aggregate the data, for
example, to show visits per day.

---

# Pagina 15

Of course, with millions of visits over time, running raw SQL queries can
become tedious, so | added one pattern that builds on event sourcing -
projections - also known as the “read model” in CQRS.

Every time | store a visit in the table, | also dispatch it as an event. Several
subscribers handle them; for example there's a subscriber that groups
visits per day which keeps track of them in a table with two columns: day
and count. It's just a few lines of code:

class VisitsPerDay

{
public function _ invoke(PageVisited $event): void
{
DB:: insert(
‘INSERT INTO visits_per_day (day, ~count~)
VALUES (?, ?)
ON DUPLICATE KEY UPDATE ‘count’ = ‘count’ + 1',
[
$eventrdate>format('Y-m-d'),
1,
]
DE
}
}

Do you want visits per month? Per URL? I'll just make new subscribers.

Here's the kicker though: | can add them after my application is deployed
and replay all previously-stored events on them. So even when | change
my projectors or add new ones, | can always replay them from the point |
started storing events, and not just from when | deployed a new feature.

---

# Pagina 16

This was especially useful in the beginning: there was lots of data coming
in that were bots or traffic that weren’t real users. | let the script run for a
few days, observed the results, added some extra filtering, threw away all
projection data and simply replayed all visits again. This way, | wouldn't
need to start all over again every time | made a change to the data.

Can you guess how long it took to set up this event sourced project? Two
hours, from start to a working production version. Of course, | used a
framework for a DBAL and an event bus, but nothing specifically event
sourcing related. Over the next few days, | did some fine-tuning and
added some charts based on my projection tables etc., but the event
sourcing setup was very straightforward to build.

And so, here’s the point I’m trying to make: the event sourcing mindset is
extremely powerful in many kinds of projects. Not just the ones that
require a team of 20 developers to work on for five years. There are many
problems where “time” plays a significant role, and most of those
problems can be solved using a very simple form of event sourcing,
without any overhead.

In fact, a CRUD approach would have cost me way more time to build this
analytics project. Every time | made a change, | would have to wait a few
days to ensure this change was effective with real-life visits. Event
sourcing allowed me (a single developer) to be much more productive,
which is the opposite of what many people believe event sourcing can
achieve.

Now, don’t get me wrong. I’m not saying event sourcing will simplify
complex domain problems. Complex projects will take lots of time and
resources, with or without event sourcing. Event sourcing simplifies some
problems within those projects, and makes others a little harder.

---

# Pagina 17

But remember, I’m not trying to make any conclusions about the total cost
of using event sourcing or not. | only want people to realise that event
sourcing in itself doesn't have to be extremely complex, and might indeed
be a better solution for some projects, even when they are relatively small
ones.

Greg Young, the one who came up with the term “event sourcing” more
than ten years ago, said that if your starting point for event sourcing is a
framework, you're doing it wrong. It's a state of mind first, without
needing any infrastructure. | hope that more developers can see it this
way, that they remove the mental layer of complexity at first and only add
it back when actually needed. You can start with event sourcing today
without any special framework, and it might improve your workflow.

You'll notice that this book won't start with all those complex event
sourcing patterns you might have heard about before, and that might
have made you take a step back from it. Instead, we're starting with the
very essence of event sourcing and looking at the world from an event
sourced perspective. Only when we've got those fundamental basics
down, we'll start worrying about applying patterns and principles to solve
complex problems.

---

# Pagina 18

PART 1

THE BASICS

In the first part of this book, we'll focus on
all the basic building blocks required to
start with event sourcing. We'll cover the
mindset behind event-driven design,
events and the event bus: projectors, event
queries, reactors (or policies), and
aggregate roots.

This part will lay the foundation that we can
build upon later in this book, where we will
learn about complex event sourcing
patterns.

---

# Pagina 19

EVENT DRIVEN DESIGN

| once had an argument with one of my colleagues about event-driven
systems. | told him | didn’t like working with events because they are an
implicit way of programming. He understood my point of view but still told
me it was worth looking into it.

My problem with event driven systems was that whenever you'd dispatch
an event, you weren't able to see right on that spot what would happen
next. Take this example:

dispatch(new CartCheckedOut($cart—uuid));

Since one event can be handled by multiple listeners, you'd have to look
up all consumers of that event if you wanted to understand what exactly
happens whenever CartCheckedOut is dispatched. Maybe there's a
listener that sends a mail to the customer, maybe an invoice PDF is
generated, or maybe the inventory of the products added to your cart is
changed. There's no way to tell what exactly will happen without knowing
and inspecting all listeners for such an event.

It's a cumbersome way of programming — or so | thought.
Ironically, it's exactly the indirect nature of event-driven systems that

opens up a world of possibilities. That's often the case in programming.
The more flexibility required, the more complex the solution.

---

# Pagina 20

Let's start by exploring that one line of code in depth: “checking out a
cart”; we'll start with a normal implementation and work our way towards
an event-driven one, discussing the pros and cons along the way. Let's
say “checking out a cart” has two side effects:

e The product inventory is updated
e An invoice PDF is sent to the customer

One way of designing the checkout flow would be to make separate
functions or classes for each step of that process and bring them
together in a class dedicated to “checking out a cart”. | like to start from
the inside out in such cases and work my way up.

For example, we could make one class that's responsible for updating the
inventory:

class UpdateInventory

{
public function __invoke(Cart $cart): void
{
foreach ($cart>items as $item) {
$item—>productinventory—subtract($line>amount);
}
}

---

# Pagina 21

And another class that's responsible for sending the invoice to the
customer:

class SendInvoice
{
public function __construct(
private GeneratePdf $generatePdf,
) {
}

public function __invoke(Cart $cart): void
{
$pdf = ($this—generatePdf) (
new InvoiceTemplate($cart)

DE

$cart+>customer>notify(

new InvoiceForCustomer($cart, $pdf)

DE

---

# Pagina 22

Finally, we can bundle them together in a class that's responsible for
“checking out the cart”:

class CheckoutCart

{
public function __construct(
private UpdateInventory $updateInventory,
private SendInvoice $sendInvoice,
) {
}
public function __invoke(Cart $cart): void
{
$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' = now(),
IDE
($thisupdateInventory) ($cart);
($this—sendInvoice) ($cart);
}
}

| prefer to split this functionality into separate classes and inject them
using Laravel's autowiring because an example like this one tends to be
larger and more complex in reality. If we keep all code in one class, that
class will grow larger and larger, making it more difficult to test, but also
more prone to bugs if we'd need to change something in it.

| described this concept before in Laravel Beyond CRUD and called them
actions: classes that do something business-related.

---

# Pagina 23

There's a problem with actions, though: just like putting all code in a
single class, actions composed out of other actions can grow quite large
as well, but without anyone knowing. If we're not careful, there's the
possibility of ending up with a deep dependency chain that's very hard to
maintain. Even in our current example, we're already pushing the limits.
Let's visualise the dependency tree:

CheckoutCart

| updaternventory

SendInvoice
GeneratePdf
PdfGenerator

zu |

| didn't show the code of the GeneratePdf action, but you can imagine
how it uses an external PDF generator library to convert, for example, an
HTML template to a PDF.

Even with this simplified example, we're already dealing with a four level-
deep dependency chain. Now let me show you a real-life example: this is
a (slightly simplified) dependency tree of a class in a project | worked on
in the past:

MandrillGateway |

CreateInvoice
CreateInvoicePaymentJob
CreatePayment
CreateStripePayment |
SendPaymentInvitationMail
| SendTemplateMail

---

# Pagina 24

The goal of all this code is to store an invoice in the database,
asynchronously create a payment via an external payment provider, and
send a custom mail with the payment link to the customer via Mandrill.

You would never write code that's nested seven levels deep, but because
classes are injected in this example, their nested dependencies are
hidden from sight unless you start looking for them. On top of that, these
actions are very much hard-wired together. Even though the functionality
is split between classes, it's still one blob of tightly knit code, looking at it
from the outside.

Seeing a dependency graph like this made me think about the limitations
of what | considered the “simpler approach”. Suddenly the indirectness of
event-driven systems offered a lot of possibilities. If we don't need to
worry about micro-managing the next steps in the program flow, we'd
have lots more flexibility, and we'd also write more sustainable code.

So let's rethink the design: what if “checking out a cart” is an event
whereas many pieces as we'd want could hook into it? Instead of
micromanaging all the steps that come with our invoice flow, we can
register our “actions” as event handlers instead.

---

# Pagina 25

With a little refactoring, our UpdateInventory action looks like this:

namespace App\Listeners;
MI ca

class UpdateInventory
{
public function handle(CartCheckedOut $event): void
{
foreach ($event>cartitems as $item) {
$product = $item—product;

$product->inventory>subtract($line>amount);

---

# Pagina 26

And this is the SendInvoice action, now living in the App\Listeners
namespace:

namespace App\Listeners;

MI ox

class SendInvoice

{
public function __construct(
private GeneratePdf $generatePdf,
) {
}
public function handle(CartCheckedOut $event): void
{
$pdf = ($this+generatePdf) (
new InvoiceTemplate($event—cart)
DE
$cart—customer notify (
new InvoiceForCustomer($event—cart, $pdf)
DE
}
}

1. Event Driven Design

25

---

# Pagina 27

It might seem like we've only added code, but keep in mind that our
CheckoutCart action can now be written like so:

class CheckoutCart

{
public function __invoke(Cart $cart): void
{
$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' => now(),
IDE
dispatch(new CartCheckedOut($cart));
}
}

But besides moving code around, what have we gained? Well, let's look at
our schema once again:

CheckoutCart

CartChecked0:

vin

SendInvoice
GeneratePdf

| PdfGenerator
_E

---

# Pagina 28

We don't need to worry about the specific side effects in any given part
of our code, and that gives us lots of freedom. What we've discussed in
this chapter is the foundation for many principles to come. An event-
driven architecture will give us freedom and flexibility. It will make what
seems like complex problems trivial to solve, it will allow us to naturally
scale our project and more. All of this built upon the simple principle of
events.

Before we discuss all those possibilities, we need to talk about the two
key aspects of our event-driven system: the event bus and events
themselves. Those are the topics for the following two chapters.

---

# Pagina 29

THE EVENT BUS

Before learning about everything that's possible with an event-driven
system, we need to understand the two most basic concepts that
underpin it. We'll start with the event bus.

Think of the event bus as the spine of any event-driven system. It's the
core that knows about all listeners and which events they handle.

LUO

---

# Pagina 30

In its simplest form, an event bus is a class with just a few lines of code: it
keeps track of which listeners are registered for which events and will
notify them every time an event is dispatched. It's really nothing more
than this:

class EventBus

{
private array $listeners = [];
public function addListener(
string $eventName,
callable $listener
): self {
$this>listeners[$eventName][] = $listener;
}
public function dispatch(object $event): void
{
$listenersForEvent =
$this>listeners[$event::class] ?? [];
foreach ($listenersForEvent as $listener) {
$listener($event);
}
}
}

This implementation is too simple to be a production-ready event bus. A
real event bus would probably:

e be able to handle events asynchronously,

e have middleware support so that developers can hook into event
dispatching, and

* likely know how to deal with other kinds of listeners besides simple
callable objects etc.

---

# Pagina 31

While a proper event bus is an interesting piece of infrastructural
software in itself, it won't be the focus of this book. Every event sourcing
package or framework will already provide an event bus that has most of
the features described above. In this book, we're more interested in what
we can do with an event bus.

So starting from now, we'll assume that the event bus is a given and we
don't need to worry about it any longer. If you want to do some code
diving to learn more, I’d recommend starting with the League/event
package. It's a proper event bus implementation from which you can learn
quite a lot.

TESTING

Since we'll assume the event bus is always a part of the framework, we
won't discuss testing its internal workings.

Throughout this book, we'll see numerous examples of events and
listeners, and testing whether they are linked correctly is an important
step in developing our application.

Testing listeners in isolation is doable by mocking the event bus itself and
observing what listeners were triggered, but we should consider whether
such tests add much value. Later in this book, we'll discover how we
balance unit and integration testing, and the latter ones will already test
our listener configuration.

We shouldn't repeat tests for the same thing, so let's hold off on mocking
the event bus for now and see where integration tests get us in later
chapters.

---

# Pagina 32

EVENTS

In contrast to the event bus, events themselves will have much of our
focus throughout this book. It's crucial to understand what an event is, so
we'll spend this whole chapter dedicated to it.

In essence, an event is nothing more than a statement of “something
happened in the system”. It's a message that's broadcasted for anyone
who's interested in hearing it. This means that “an event” isn't by
definition only bound to our own program: complex systems might need
to broadcast events to the outside world, because other systems listen to
them.

But we're getting ahead of ourselves; first we need to agree on the details
that make an event. In some cases, the event itself is enough for listeners
to handle it. In other words: an event could be an “empty message”. The
fact that the message is sent is enough. Martin Fowler gives these kinds
of events the fitting name of Event Notification: events that are only used
as a ping for their listeners.

Such an event would be as simple as this:

class CartCheckedOut {}

You'll immediately notice that it’s difficult to come up with a good use
case for such events: a CartCheckedOut event without knowing which
cart was checked out is useless. However, you could design systems that
would listen to those notifications and in turn look in the database or
somewhere else for what exactly changed.

---

# Pagina 33

Nevertheless, you probably have the same reservations as | do: events
without any context information don't seem that useful.

That's why most events carry some kind of state with them. If events are
messages, then their data represent the message's body. Martin Fowler
calls this principle Event-Carried State Transfer: the event contains some
information to make it more useful. In the case of our CartCheckedOut
event, we could add a cart ID to indicate which cart we're talking about:

class CartCheckedOut

{
public function __construct(
public int $cartId,
) {
}
}

Note that | prefer to use public properties in events. It's been a long
standing convention in our projects that event data is read only, and
within our team we're fine keeping that rule without programmatically
enforcing it. If you don't feel confident with such a design though, you're
free to add getters and make your event properties private instead.

Event-carried state transfer poses the question though: what information
do we send with events, and more importantly, what information do we
not? Couldn’t we send the cart model as a whole, instead of only its ID?

Let's look at an example that would make the problem with such an
approach clearer. Imagine an InvoiceGenerated event that's triggered
when the invoice PDF generator has finished its job. Would you send the
PDF file itself via the event, or rather its path? If we're using events only
as an in-memory mechanism to send messages in our own codebase,

---

# Pagina 34

then the answer would be “probably both”. But what if we'd send our
messages across to other services, or maybe store a serialized version of
events in a database? Then we wouldn't be able to send the PDF itself via
the event as it would lead to significant memory issues.

These kind of problems might seem like an edge case but there's one way
of using events that | didn't mention yet, and where the question of how
to serialize events becomes very important: event sourcing.

With event sourcing, we mean that the messages in our system aren't just
broadcasted and forgotten about. Instead, every event is stored in some
kind of database or somewhere else on disk. The first advantage of doing
so is that we get a log of all events that happened in the system. More
importantly though, event sourcing doesn't use events as a mechanism to
handle secondary functionality as we often see in Laravel; instead events
themselves become the central mechanism of our system.

Take a look at our previous CheckoutCart action:

class CheckoutCart

{
public function _ invoke(Cart $cart): void
{
$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' => now(),
]);
dispatch(new CartCheckedOut($cart));
}

---

# Pagina 35

Here we dispatch the CartChecked0ut event only to handle side effects of
the cart being checked out (updating inventory and sending an invoice
PDF to the customer). What if we turned things around and “updating the
cart's status” is also considered part of those “side effects”?

Our CheckoutCart action would look like this:

class CheckoutCart

{
public function _ invoke(Cart $cart): void
{
dispatch(new CartChecked0Out(
cartId: $cart>id,
checkoutDate: now(),
ODE
}
}

The handler dedicated to updating the cart would look like this:

class CheckoutCartProjector

{
public function handle(CartCheckedOut $event): void

{
$cart = Cart::find($event—cartId);

$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' => $event—checkoutDate,

1);

---

# Pagina 36

Now, | realise there are a few things happening here that might seem
strange. What's that CheckoutCartProjector about? Why is the checkout
date suddenly passed into the event? We'll cover those questions, and
more, soon. First it's important to understand the second crucial part of
event sourcing. If events are stored in the database, and if everything in
our application is a side effect of those events, what would happen if we
threw away all our data except for the events, and replayed all events?
Dispatch them again, to trigger all side effects once more.

Imagine if there also was a CartCreated event and a CartItemAdded
event, stored in the database with all relevant data. We could throw away
our cart, and rebuild it based on the information saved in the stored
events. Such a collection of stored events are called an event stream: it's
a chronological list of events that belong together, for example the events
that make up one cart.

Compare this approach to traditional CRUD applications. The most
important difference is that every CRUD action will overwrite existing
data. Event sourcing only adds new data, by recording new events on top
of the old ones. You never lose information about what happened in the
past. If you want to achieve the same result in CRUD applications, you'd
have to explicitly provide logging or history infrastructure to keep track of
what happened, with event sourcing this is a given from the start.

It might seem like there's little to gain from having such a built-in log, but
we'll discover several powerful patterns that build on this simple principle
throughout this book. I’m sure you'll start to appreciate the power of
event sourcing as we progress.

---

# Pagina 37

There are some side notes to be made. With event sourcing, there are
lots of intricacies to deal with: surely we wouldn't want to send an invoice
PDF a second time to the customer when we rebuild our application? How
do we keep track of incremental IDs if everything is thrown away? How
can we make events serializable so that they can be stored ina
database?

There's a lot of ground to cover when it comes to event sourcing and we'll
need the better part of this book to manage it all, but it's already
important to understand the benefits it brings:

e stored events are a log of everything that happened in your system;

e events can be replayed, meaning you can rebuild old state, or build
new state based on old events after the fact; and

e modelling with events is a natural way of “thinking about the world” —
we'll explore this topic in the next chapter.

TESTING

As long as we respect the strict boundaries that make an event — a
simple data class without any logic — there’s no reason to write explicit
tests for them. That is: only when you use strictly typed properties.

I'm a big proponent of using PHP's type system to its full extent and, as
well as that, use whatever's available in the static analysis world to reduce
the amount of tests needed. Diving deeply into the topic of static analysis
is outside the scope of this book, but if you want to read more about it
you can read my book “Front Line PHP”.

---

# Pagina 38

MODELLING THE WORLD

In traditional CRUD applications, we usually think in terms of “entities” or
“models”. For example, when our client tells us they want us to build a
shopping cart, most of us instinctively think about what models would be
related to that feature. There's the Cart, there probably will be a
CartItem, a Customer and Product. We start with the data schema and
work our way from there towards the functionality.

When you think about it, this is actually a strange way of modelling what
happens in the real world as code. Humans don't only think in terms of
nouns like Cart and Product. Verbs are equally important as well. If you'd
ask someone to describe their real-life shopping process, it would sound
more like this:

“I go to the shop, | take a cart, | walk around the aisles, | fill my cart, |
make my way towards the cash register, and | pay the cashier.”

We think in processes, with nouns and verbs, not entities on their own. It
turns out it becomes natural to design our code in ways so that it more
closely resembles this way of thinking. And — who could have guessed it
— events are a much better starting point than models or entities to do
this.

There's CartCreated, CartItemAdded and CartCheckedOut; these events
tell so much more about what the system can actually do, compared to
just models.

---

# Pagina 39

Combine this idea with event sourcing, where the event itself is saved,
and everything else is considered a side-effect. That means that models
like Cart and CartItem are side effects — results — of the events that
happened in the system. They are one interpretation of the event stream.
What we'd call “models” in a traditional Laravel application are no longer
the source of truth - events are. Models merely give you a window to look
into the event stream. That's why from here on out, we'll not use the term
“model” anymore but call them projections instead.

We'll look at projections in depth in the next chapter because first, | want
to shift our focus back to the events. Projections are only a side effect of
those events, and events are a more accurate way of representing the

world (or a small part of it). That means that our starting point should be
by using events and worry about all their side effects later.

When a client asks you to build a shopping cart, you'll probably make
some kind of analysis before actually writing code. These could be user
stories, UML diagrams, whiteboard sketches, etc. | want to put all of
those aside for now and only focus on the most important building block:
events. We're going to design the cart system together, and we're going
to make a diagram of the process flow first.

---

# Pagina 40

“A shopping cart”, that's what we're going to make. Imagine we have a
whiteboard in front of us and a bunch of sticky notes that we can use to
visualize the process flow. What events could happen with our cart? We
could add items to it, which we could also remove again, and we could
check it out. Let's visualize those events.

Of course, “checking out a cart” means we'll also have to make a
payment. Let's add a PaymentCreated event as well.

4. Modelling the World 39

---

# Pagina 41

It's safe to say that payments might not always succeed, so we'll probably
need to make a distinction between a payment being paid, and a payment
failing.

What's still missing is some kind of end result. When a cart is checked
out, it usually results in some kind of order.

4. Modelling the World 40

---

# Pagina 42

It also makes sense that an order can be completed, meaning the client
received their products and nothing more should be done. If an order can
be completed, it makes sense that it can also be cancelled. For example:
if the payment failed, the order shouldn't continue to be processed.

4. Modelling the World

41

---

# Pagina 43

Finally, and this is a more technical one: there needs to be some kind of
“starting point”, before being able to add items to a cart. A customer will
actually need an existing cart before adding items to it. In real life, we'd
call this action “taking a cart”, but that doesn't really translate well to an
online shop. So let's call this event CartInitialized; it will probably
happen behind the scenes when a user's session starts, but it’ll be there
nevertheless.

4. Modelling the World

42

---

# Pagina 44

What we've just done with our sticky notes is called event storming — or
least, the first step of it. It's a brainstorming technique that aims to clarify
the process flow using events. Our diagram is still missing things, but
starting out with events is the way to go: they are the core building
blocks of our application, so it makes sense to begin with them.

Event storming has a few advantages. Normally you'd do event storming
sessions with your client in the same room. It's an easy way for non-
technical people to describe their expectations while making a diagram
that closely matches the actual implementation in code. Furthermore, it
can be done completely without any computers or software; you just
need a bunch of colored sticky notes, a pen and a wall to stick them to.

Our event storming session, however, isn't done yet. There's lots of
information missing still. We'll continue to work on this diagram
throughout this book. But first, we'll implement the events themselves
and figure out a way to store them.

---

# Pagina 45

STORING AND PROJECTING EVENTS

When we discussed the event bus back in chapter 3, | described how it
can support functionality like asynchronous events, middleware, etc.
Something that | didn't mention yet is that the event bus is also the entry
point for storing and replaying events in an event-sourced application. In
this chapter, we'll take the first steps towards working with stored events.

From here on out, our code samples will be written in a Laravel
application, using a package dedicated to event sourcing:
spatie/laravel-event-sourcing. This package isn't needed for you to
follow along; it only gets rid of boring boilerplate code that we'd otherwise
need to write ourselves, like an event bus as described above. This
package allows us to focus on the part where we can design an
application based on events, instead of having to deal with all kinds of
infrastructure code.

---

# Pagina 46

We ended the previous chapter with a diagram that looked like this:

Before we translate this diagram to code, it's best to discuss how were
going to group code together. Everything in our diagram is related to
carts, but there will be much more code added on top of those events. It's
good to come up with some sort of categorization, to keep our individual
parts maintainable. | like to draw some inspiration from the DDD
community and make so-called aggregates: an aggregate is a group of
code that can be considered “a whole”.

5. Storing and Projecting Events 45

---

# Pagina 47

A great source on the topic of aggregates is Eric Evans’ book called
“Domain-Driven Design”, there's also Martin Fowler who describes them
like so:

A DDD aggregate is a cluster of domain objects that can be treated as a
single unit. An example may be an order and its line-items; these will be
separate objects, but it's useful to treat the order (together with its line
items) as a single aggregate.

In other words: an aggregate represents a group of concepts that belong
together, like orders and their lines. It doesn’t make sense to work with
order lines outside the context of orders, which is why an order and its
lines can be considered an aggregate as a whole.

With that in mind, we're able to identify four aggregates in our diagram:

e the cart, responsible for customers adding and removing items to and
from their cart, up until the point of checking it out;

e the order, responsible for the flow that happens after the cart is
checked out;

e a product's inventory, which is a secondary concern when customers
are adding items to their cart; and

e the payment, which deserves its own process flow, given all the state
changes that usually come along with it.

---

# Pagina 48

Reflecting these changes on the diagram, we end up with something like
this:

For now, we're only using aggregates as a way of grouping code together,
but were going to take it a few steps further in upcoming chapters. Were
going to assign an identity to those aggregates so that all events will be
related to a specific aggregate instance. Think of it like you'd assign an ID
to a Cart Eloquent model. Instead of such an ID identifying only one
database row, it’ll be used as the identity of the group, the aggregate, as
a whole.

5. Storing and Projecting Events 47

---

# Pagina 49

Likewise, whenever an event is dispatched, it’Il originate from one of
these aggregates. It'll be crucial to be able to trace back an event to its
point of origin. For example: “this CartItemAdded event is associated with
cart number 1”. In other words, this event originated from the Cart
aggregate, and specifically the one with ID 1.

Speaking of those IDs, there's an important note to make about them. We
established that events will be the source of truth in our application,
which means that we should never rely on data that's unknown to the
event. IDs are the perfect example: if we're going to initialize a Cart, it
would normally be assigned an ID given by the database using an auto-
incrementing key. However, if we throw away our projections to rebuild
them from the event stream, we'd lose the original ID and the database
would generate a new one. Imagine there were other resources linking to
that cart with its ID, which suddenly changed because we decided to
rebuild all carts. This would result in numerous amounts of problems and
bugs.

Keep in mind our one crucial rule when it comes to event sourcing: events
are the only source of truth. If data isn’t present on an event, it can’t be
trusted. In practice, this means that we'll use UUIDs instead of IDs,
because they are much simpler to generate from the outside — you'll see
this in practice soon.

Next, as we saw in chapter 4, we should carefully think about what data
we send with events. Remember, we're going to save these messages in a
database, so it's crucial they can be properly serialized. It's best not to
store complex objects as a whole but to convert them to an easily
storable format.

---

# Pagina 50

With all of that being said, let's look at what our first event would look like,
the CartInitialized event:

<?php

namespace App\Cart\Events;

use Carbon\Carbon;
use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class CartInitialized extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public string $customerUuid,
public Carbon $date,
) {
}
}

Notice the ShouldBeStored class we're extending from, provided by the
event sourcing package. It adds functionality for serializing and
deserializing stored events. The rest is fairly simple: it's a class containing
some data which is relevant to “when a cart is initialized”. One of its
properties is the cart's UUID; as we saw earlier, it’s important to store it in
the event to be able to rebuild our application state when needed.

---

# Pagina 51

Let's take a look at another event, the CartItemAdded event:

namespace App\Cart\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;
use App\Product\Price;

class CartItemAdded extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public string $cartItemUuid,
public string $productUuid,
public int $amount,
public Price $currentPrice,
) {
}
}

Besides keeping track of the cart's UUID and its own UUID, note that
we're also storing the current price and not just a reference to the product
itself. Imagine you're adding an item to a cart that has a discounted price,
which is changed by an admin right after you've added it. You still want
the old price to be used at checkout. At least: that's the business rule I've
established for this example. It might be that there are even more
complex business rules in real life, which is why the event storming
sessions are so important. By talking about the application flow with your
client, these kinds of rules are being discussed and become clear before
actually writing code.

---

# Pagina 52

Next, we need a way for our events to be dispatched and stored.
Remember our action classes? That's where we'll need to make some
changes. For example, here’s the action to initialize a cart:

class InitializeCart
{
public function __invoke(Customer $customer): Cart

{
$cartUuid = vuvid();

$event = new CartInitialized(
cartUuid: $cartUuid,
customerUuid: $customer—uuid,
date: now(),

DE
$event—handle();

return Cart::find($cartUuid) ;

---

# Pagina 53

There are a few interesting things going on, so let's go through them step
by step.

Dispatching the event

We're calling $event>handle(), a method that's provided on the
StoredEvent class by the package. This is not the best way to dispatch
and store events, and we're only doing this temporarily. In later chapters,
we'll discover better ways to handle the event flow, and we'll refactor this
example accordingly.

Returning a cart

Wherever we use this InitializeCart action, chances are we'll want to
do something with the cart after it's initialized. Imagine this action is used
in a controller, and we'd like to send the cart UUID and status back to the
customer.

Remember that Cart is a projection, a side effect of the event (we'll take
a look at it in depth in a minute). Being a projection means that we're only
able to immediately return a Cart from this action if we know that events
are handled immediately when dispatched. As we'll see later in this book,
event-driven design is a suitable technique to build asynchronous
systems or distributed systems that communicate with each other in an
asynchronous way. In those cases, we won't be able to ensure that the
projection exists immediately after the event was dispatched.

For now, we'll assume that we're working in a synchronous system and
that all events are handled immediately. This allows us to return a Cart
directly from our action.

---

# Pagina 54

What we haven't discussed yet is how such a projection is actually made
after an event was dispatched.

A projection is a database table (or any other way of storing data) that
represents one way of looking at the event stream. It doesn't have to be
the only way; it's just one interpretation of the events that happened. In
this case we'll call the projection the Cart. Since we're going to store
projections in a database, they will be normal Eloquent models as you'd
know them in a typical Laravel application. Normal, but with one
difference: projections are based on the event stream, and we're not
allowed to make changes to them from outside that stream. Remember:
events are the only source of truth! In other words: every change to our
projections should be a side effect of events.

To prevent us from forgetting this rule, the event sourcing package
introduces a new class called Projection. This class extends from
Laravel's Eloquent models as we know them, with the exception that it
prevents you from saving data directly to them — I'll show you how they
are used in a moment.

---

# Pagina 55

Let's start with what the cart projection itself would look like:

namespace App\Cart\Projections;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\EventSourcing\Projections\Projection;
use App\Cart\States\CartState;

[kk

* @property string $vvid

* @property int $total_price_excluding_vat

* @property int $total_price_including_vat

* @property CartState $state

* @property-read \App\Shop\Customer\Customer $customer

* @property-read \App\Shop\Cart\Projections\CartItem[] $items
*/

class Cart extends Projection

{
protected $casts = [
'total_price_excluding_vat' = 'integer'
'total_price_including_vat' = 'integer'
'state' = CartState::class,
lg
public function customer(): BelongsTo
{
return $this—beLongsTo(Customer :: class);
}
public function items(): HasMany
{
return $this—hasMany(CartItem:: class);
}
}

5. Storing and Projecting Events

---

# Pagina 56

As you can see, a normal Eloquent model. Note that I’ve also added the
property doc blocks for convenience. If you're unsure about that
CartState class, you can read about it in the documentation of
spatie/laravel-model-states or in Laravel Beyond CRUD; in short it’s a
class that encapsulates all state-related logic for a Cart.

The migration of our projection looks like this:

Schema::create('carts', function (Blueprint $table) {
$tableuuid('uuid');

$table=>uuvid('customer_uvid');

$table>foreign('customer_uvid')
—references('uuid')
>on('customers');

$tablestring('state');

$tableinteger('total_price_excluding_vat')—default(@);
$table->integer('total_price_including_vat')>default(0);

$table>timestamps();
});

---

# Pagina 57

Now that we have a place to store data, we'll need a place to hook into

the events and actually save the projection. The classes responsible for

listening to events and projecting data into the database are called
projectors:

namespace App\Cart\Projectors;

use Spatie\EventSourcing\EventHandlers\Projectors\Projector;
use App\Cart\Events\CartInitialized;

use App\Cart\Projections\Cart;

use App\Cart\States\PendingCartState;

class CartProjector extends Projector

{
public function onCartInitialized(CartInitialized $event):
{
(new Cart)—writeable()—create([
'uvid' > $eventcartUuid,
'state' = PendingCartState::class,
‘customer_uuid' > $event—customerUuid,
'created_at' = $event—date,
IDE
}
}

Depending on how the event sourcing package is configured, it can
automatically discover projectors and hook them up as listeners to

void

events. In this case you can assume that CartProjector is automatically

registered as a listener class, and that onCartInitialized will be called

whenever a CartInitialized event is dispatched.

---

# Pagina 58

Let's note a few things.

Writable projections

Like | said before, projections by default can’t be written to as a safety
mechanism. The only place you should make changes to projections is
within projectors. This is why you need to explicitly call writeable() on
the cart; otherwise you'd get an error when trying to save it.

Storing data

Also, note that we're not generating any new data like IDs or UUIDs in
projections: the event is the source of truth, and it contains the UUID for
this cart. The same goes for created_at: we're not generating a
timestamp when creating the projection. The cart was created the
moment the event was dispatched, not when one of its side effects were
handled.

Imagine if we threw away this Cart projection and rebuilt it two weeks
after the cart was actually initialized. We'd still want its created_at date
to be whenever the event was originally dispatched, not when the
projection was rebuilt.

Rebuilding projections

I've already mentioned “rebuilding projections” several times, but | haven't
explained how it works yet. We'll discuss this in the next chapter.

---

# Pagina 59

Before ending this chapter, let's look at one more projection: the one for
adding a cart item. Every time a cart item is added, we should add a row
inthe cart_items table and link it to the cart, but we should also update
the cart’s total price. We could calculate this kind of information on the fly
whenever we're working with a cart, but I’d say it's better to store it in the
database instead. Having this kind of information allows us to query it
directly in the database and has very little impact on our code.

In essence, we could say there are two side effects when adding an item
to a cart: the cart item itself should be added, and the cart’s price should
be updated.

---

# Pagina 60

Since CartItem is another projection, we'll add a dedicated
CartItemProjector for it. This projector doesn’t do much besides storing
the data from the CartItemAdded event as a projection in the database:

namespace Spatie\Shop\Cart\Projectors;

use Spatie\EventSourcing\EventHandlers\Projectors\Projector;
use Spatie\Shop\Cart\Events\CartItemAdded;

use Spatie\Shop\Cart\Projections\Cart;

use Spatie\Shop\Cart\Projections\CartItem;

class CartItemProjector extends Projector
{
public function onCartItemAdded(CartItemAdded $event): void
{
(new CartItem)>writeable()>create([
'uvid' > $eventcartItemUuid,
'cart_uvid' > $eventcartUuid,
'product_type' = $event—productType,
'product_id' = $event—productId,
'amount' => $event—amount,
'price_per_item_excluding_vat' >
$event—currentPrice>pricePerItemExcludingVat()

'price_per_item_including_vat' >
$event—currentPrice>pricePerItemIncludingVat()

'vat_percentage' >
$event—currentPrice>vatPercentage(),
'vat_price' >
$event—currentPrice-vatPrice(),
'total_price_excluding_vat' >
$eventgetTotalPriceExcLludingVat(),
'total_price_including_vat' >
$eventgetTotalPriceIncludingVat(),

---

# Pagina 61

Updates to the Cart should be handled by our CartProjector:

class CartProjector extends Projector

{
MI ca
public function onCartItemAdded(CartItemAdded $event): void
{
$cart = Cart::find($event—cartUuid) ;
$totalPriceExcludingVat = $cart—total_price_excluding_vat
+ $eventgetTotalPriceExcludingVat();
$totalPriceIncludingVat = $cart>total_price_including_vat
+ $eventgetTotalPriceIncludingVat();
$cart>writeable()>update([
'total_price_excluding_vat' = $totalPriceExcludingVat,
'total_price_including_vat' = $totalPriceIncludingVat,
1);
}
}

Here we can see a glimpse of the power of the indirect nature of event-
driven architectures. We didn't need one large class that knows about all
the steps there are to adding a cart item. Instead, we end up with several
small and isolated listeners that handle their specific piece of the program
flow.

The more you work with event sourcing, the more you'll appreciate this
behaviour. It's an extremely flexible way to model complex flows while at
the same time keeping individual pieces of the puzzle small and concise.

---

# Pagina 62

TESTING

I've already mentioned before that you should aim to only store simple
values in events. Not only to make serializing them easier but also to
avoid having to test several getters or static constructors.

There are, of course, cases where those methods really help out, but
remember to keep them at a minimum. If you're adding any functionality
to your event classes, make sure you write a test for it. It’s usually only a
few lines of code:

class CartItemAdded extends ShouldBeStored
{
YA

public function getProduct(): Product
{

return Product :: find($this>productUuid) ;

---

# Pagina 63

/*x* @test x/
public function test_get_product(): void

{
$product = ProductFactory ::new()—create();
$event = new CartItemAdded(
FP aw Wo
productUuid: $product—uuid,
DE
$this>assertTrue($product>is($event+>getProduct()));
}

Regarding testing projectors, we'll first cover them more in-depth and
look at testing them afterwards.

If you're following along, feel free to implement the removal of cart items
yourself. We're going to end this chapter here and continue with more
advanced projector techniques in the next one.

---

# Pagina 64

PROJECTORS IN DEPTH

Up until this point, we've covered the technical basics of event sourcing:
how to store events and project them. It might leave you wondering if
we've actually gained much by using an event-driven approach. On the
surface, it might seem like we've added several more steps to achieve the
same goal.

That perception will change with this chapter: we're going to look at what
a simple concept like projectors allow us to do.

Have you ever had a client ask about a new feature, where you had to tell
them it would only work on data that's added after the feature was
deployed? An example: imagine your client wanting to do some in-depth
analysis on customer behaviour. Maybe they'd like to identify customers
that took less than 10 minutes to check out their cart. Now, what if we
didn't keep track of the checkout date and time yet? You would need to
add a new checkout date field on the cart, which would be null for all
carts existing before this feature.

With event sourcing however, we've got more flexibility. The fact that “an
event happened” is information that's usually missing in a traditional
application where you don't keep track of every change. An event-
sourced system, on the other hand, keeps track of when events were
originally dispatched. This essentially gives us a chronological log of
everything that happened in our system.

---

# Pagina 65

So without having to change the database schema, we can solve our
client's problem, because event sourcing captures the essence of time as
well. From my experience, it's those time-sensitive questions that often
offer the most value to the business. They allow us to monitor and report
on our application flow throughout time and help us make decisions
based on those metrics after the facts.

To solve our problem of customers with a quick checkout, there are in
fact two solutions: we could either add a field on the Cart projection, or
we could make a dedicated projection for this kind or report. Let's start
with the first.

Our code is running in production and we need to add a new field to an
existing table. We'd start with a migration:

public function up()
{
Schema::table('carts', function (Blueprint $table) {
$tabledateTime('checked_out_at')—nuLlable();

---

# Pagina 66

Next, we need to make sure this field is projected as well. Let's go to our
CartProjector. The onCartChecked0ut method was already implemented:

class CartProjector extends Projector

{
Ul
public function onCartCheckedOut(
CartCheckedOut $event
): void {
$cart = Cart::find($eventcartUuid) ;
$cartwriteable()update([
'state' => CheckedOutCartState::class,
IDE
}
}

Now we need to know when the event happened. Our event itself doesn't
keep that data (since we didn't add a field for it), but there still is a way to
determine its creation date. Whenever an event is serialized to the
database, it’s wrapped in an EloquentStoredEvent model — a normal
Eloquent model. It doesn’t only store the serialized event though; it also
keeps track of some meta data, including its creation date. If we can
retrieve the stored event model for this event, we can access its data.
Luckily every event class automatically gets some meta data attached to
it, including the ID that's used to store it in the database.

Knowing all of that, retrieving the stored event is nothing more than a
normal database query:

$storedEvent = EloquentStoredEvent::find($event+>storedEventId());

---

# Pagina 67

Bringing it all together, we'd refactor our projector like so:

class CartProjector

{
Ul ci
public function onCartCheckedOut(
CartCheckedOut $event
): void {
$cart = Cart::find($event—cartUuid) ;
$storedEvent = ELoquentStoredEvent :: find(
$event—storedEventId()
DE
$cartwriteable()—update([
'state' = CheckedOutCartState::class,
'checked_out_at' = $storedEvent—created_at,
Di
}
}

However, we're not done yet! If we'd push these changes to production,
they would only affect carts that were checked out after our deploy.

Remember how | explained that event sourcing enables us to rebuild our
application state from scratch? We could essentially throw away all of our
data, except the events themselves, and rebuild everything again. That's
exactly what we're going to do: throwing away all carts and replay the
events. We could, in theory, throw away and rebuild everything, but you
can imagine how that would take lots of time. So instead of starting from
scratch, we're only going to replay the events related to carts.

---

# Pagina 68

Before replaying, we'll need a way to reset our carts table. Projectors
have a built-in solution for this: the resetState() method:

class CartProjector extends Projector

{
public function resetState(): void
{
Cart :: query()—delete();
}
Ul
}

This method is run whenever we replay the projector. The final thing to do
after deploying our changes is to actually replay this projector. This is
done with the following artisan command:

php artisan event-sourcing:replay \
"App\\Cart\\Projectors\\CartProjector"

After this command is finished, the events will have been replayed and
the cart projector would have written the checked out date to all carts,
including those in the past.

Throwing away all carts and rebuilding them can become quite expensive
over time. Imagine a production system with years of data; rebuilding all
carts could take hours, maybe even days. You wouldn’t want your system
to be down in “maintenance mode” all that time.

---

# Pagina 69

We're going to cover deployment strategies for such cases in a later
chapter, but it's also worth mentioning another solution.

Instead of changing the cart itself, we could make a new projection,
dedicated to the report our client is asking. They want to know what
customers checked out their cart in less than 10 minutes, so let's make a
dedicated table that keeps track of the amount of time a cart was active.
Here's the migration:

Schema ::create('cart_durations', function (Blueprint $table) {
$table>uvid('uvid');
$table>uvid('cart_uvid');
$table>dateTime('created_at');
$table>dateTime('checked_out_at')+nullable();
$table->integer('duration_in_minutes')>nullable();

});

And here’s the projection:

class CartDuration extends Projection
{
protected $guarded = [];

public $timestamps = [];

protected $casts = [
'created_at' => 'datetime',
'checked_out_at' => 'datetime',
'duration_in_minutes' => 'integer',

Ng

---

# Pagina 70

Finally, we'll have to make a projector. We're going to make a new class,
but we'll listen to the existing CartInitialized and CartCheckedOut
events:

namespace App\Cart\Projectors;

M

class CartDurationProjector extends Projector
{
public function onCartInitialized(
CartInitialized $event
): void {
$createdAt = EloquentStoredEvent::find(
$event—storedEventId()
)-created_at;

(new CartDuration) >writeable()—create([
'uvid' > $eventcartUuid,
'cart_uvid' > $eventcartUuid,
'created_at' = $createdAt,

1);

---

# Pagina 71

public function onCartCheckedOut(
CartCheckedOut $event
): void {
$checkedOutAt = Carbon::make(
ELoquentStoredEvent :: find(
$event—storedEventId()
)—created_at

DE
$cartDuration = CartDuration:: find($event—cartUuid);

$durationInMinutes = $checkedOutAt
+diffInMinutes($cartDuration+>created_at);

$cartDuration>writeable()>update([
'checked_out_at' = $checkedOutAt,
'duration_in_minutes' => $durationInMinutes,

1);

Whenever a cart is initialized, this projector will create a new
CartDuration projection, and store the date the event was triggered.
Note that we're repurposing the cart’s UUID as the duration’s UUID. Since
Cart and CartDuration are a one-to-one relation, it's OK to reuse it.
Technically you wouldn't even need a dedicated UUID for this projection,
but Laravel expects it to be there nevertheless.

Next, when a CartCheckedQut event is triggered, we update the existing
CartDuration for that cart, and calculate the duration in minutes. When
this projector is run for previously dispatched events, it will create a new
CartDuration for all existing carts because of the CartInitialized
event, as well calculate the duration when those carts were finally
checked out.

---

# Pagina 72

The only thing left to do is deploy these changes, and replay the events
on our newly created projector:

php artisan event-sourcing:replay \
"App\\Cart\\Projectors\\CartDurationProjector"

You can see how we've created another interpretation of the same event
stream by creating a new projector that listens to the same events. It's
once again an illustration of how events are the only source of truth, and
projections are only a side effect.

Besides being able to act upon things that happened in the past, there's
another benefit we've gained: once our CartDuration projections are
generated, it’s very easy to read from them. We don't have to do any in-
memory calculations or database joins: the data is right there, whenever
we need it, in the right format. This also means that you could make
dedicated projections for specific pages, even when those projections are
based on the same event stream. No need to dynamically build an admin
dashboard based on the projected carts. Let's just make a dedicated
projection for that dashboard.

Finally, there's no more fear of missing out: you can add however many
projections you want after your application has gone into production. As
long as the events are stored, you're free to replay them as many times
and in whatever way you'd like. We'll cover the power of projections even
further when we discuss CQRS, a topic for a later chapter.

---

# Pagina 73

TESTING

Projectors usually don't do much more than moving data from events to
projections. A classic projection test would consist of manually sending
an event to a projector, and asserting whether the right projection was

made.

/*x* @test x/

public function cart_initialized(): void

{
$projector = new CartDurationProjector();
$event = CartInitializedFactory ::new()—create();
$projector>onCartInitialized($event);

$cartDuration = CartDuration:: find($event—cartUuid);

$this-assertNotNull($cartDuration);

---

# Pagina 74

In case of the cart duration calculation, there's a bit more to test:

/*x* @test x/
public function cart_checked_out(): void

{

$projector = new CartDurationProjector();

$cartDuration = CartDurationFactory::new()
+createdAt(Carbon::make('2021-01-01 10:00'))
>create();

$event = CartCheckedOutFactory ::new()
+>withCart($cartDuration>cart)
—createdAt(Carbon::make('2021-01-01 10:25'))
create();

$projector>onCartChecked0ut($event);
$cartDuration>refresh();
$this>assertEquals(

25,

$cartDuration+>duration_in_minutes

DE

What we haven't tested yet is whether these projectors actually listen to
the right events. That's something we'll come back to later when we're
writing integration tests.

Caveats

Before ending this chapter, | need to mention a few caveats.

---

# Pagina 75

The first one | mentioned already: replaying events can be time-
consuming. There are cases where this isn't a problem, but sometimes
you need to be aware that your deployment strategy might become more
complex.

Next, there's also the matter of which data to store in events. While
making changes to projections is easy, making changes to events (like
adding a property or removing one) is very difficult. Changing an event
might have big consequences when replaying them. This is also a topic
we'll spend a chapter on later in this book.

Despite these caveats, | think there's lots of value in using an event-
sourced system. While some problems are harder to solve because of
event sourcing, others become trivial. We'll dedicate the future chapters
to further exploring everything that’s to be gained from using event
sourcing. Even more is possible, thanks to the simple concept of storing
events.

---

# Pagina 76

EVENT QUERIES

While projections are a powerful tool, they also have their shortcomings.
Imagine your client asking for different kinds of reports. In that case,
there might be some overhead to making a dedicated projection for every
single report. If reports need to be filterable on top of that, you might end
up with lots of iterations of the same projection.

Take this example: your client wants a report that shows earnings for
products for a given period. In other words: both product and period are
two variables. It would be impossible to generate a row for every possible
period and product combination.

One way of solving such a problem with projections is to have a
normalized data set, and group them together on the fly. You could keep
a projection that lists earnings per product per day and filter and
aggregate that data based on the user's request.

That is a valid approach to the problem, though there's an easier solution
that skips the need for using an intermediate projection table: event
queries.

An event query is a class that gathers a bunch of events and replays
them on the fly. The difference with replaying projections is that an event
query keeps track of “application state” exclusively in-memory: it won't
store anything in a database. Every time you perform an event query, it
will rebuild its internal state again. This principle allows you to build a

---

# Pagina 77

highly customizable query that can expose results based on the user's
needs.

Let's start with our event query class:

namespace App\Reports;

use Illuminate\Support\Collection;

use Spatie\EventSourcing\EventHandlers\Projectors\EventQuery;

use Spatie\EventSourcing\StoredEvents\Models\
EloquentStoredEvent;

use Spatie\Period\Period;

class EarningsForProductAndPeriod extends EventQuery
{
public function __construct(
private Period $period,
private Collection $products
) {
M

7. Event Queries

---

# Pagina 78

Whenever we create a new event query, we'll want to load the related
events into memory. We've already seen that events are stored in the
ELoquentStoredEvent model, and that we can use it to query our stored
events:

public function __construct(
private Period $period,
private Collection $products
) {
ELoquentStoredEvent :: query()
—whereEvent (OrderCreated :: class)
—whereDate(
'created_at', '=', $this—-period—getStart()
)
—whereDate(
'created_at', '<', $this>period>getEnd()
)
—cursor()
>each(
fn (EloquentStoredEvent $event) >
$this apply ($event—toStoredEvent())

Since there are potentially millions of events stored in our database, it’s
best to keep performance in mind:

e we filter events based on their type - we're only interested in
OrderCreated events; next

e we filter on the period to further narrow our query; and finally

e we use a cursor to load stored events incrementally instead of loading
all of them into memory at once.

---

# Pagina 79

With all relevant events available, we loop over them and apply them
using $this—apply(). Under the hood, this method looks for event
listeners on the query class itself, and calls those listeners as if the event
was dispatched just now; much like replaying events for a projector. Such
a listener is a protected method on the event class itself, and looks like
this:

class EarningsForProductAndPeriod extends EventQuery
{
M ca

private int $totalPrice = 0;

protected function applyOrderCreated(
OrderCreated $orderCreated
): void {
$orderLines = collect(
$orderCreatedorderData->>orderLineData

DE

$totalPriceForOrder = $orderLines
—>filter(function (OrderLineData $orderLineData) {
return $this>products—>first(
fn(Product $product) >
$orderLineData>productEquals($product)
) # null;
})
>sum(
fn(OrderLineData $orderLineData) >
$orderLineData>totalPriceIncludingVat

DE

$this>totalPrice += $totalPriceForOrder;

---

# Pagina 80

Let's go through this step by step. The first thing you should note is that
whenever a cart is checked out, an order is created. That's why we listen
to the OrderCreated event: it's the proof the sale actually happened.

If events tend to grow large in data, it might be a good idea to use data
transfer objects in them. That's exactly what happens with those
OrderData and OrderLineData objects. They are simple objects
containing data that can be serialized.

Next, we filter our collection of order lines by the products in them. We're
only interested in products that match our predefined filter.

Finally, we add all the earnings from individual order lines together, and
increase our internal totalPrice value. Remember that we're applying
event after event, so we need to keep track of the grand total using an
instance variable.

After all events are applied, the only thing left to do is expose the internal
totalPrice to the outside world:

class EarningsForProductAndPeriod extends EventQuery
{
M

public function totalPrice(): int
{

return $this>totalPrice;

---

# Pagina 81

With all of this in place, we're now able to generate these reports on the
fly, in memory:

$report = new EarningsForProductAndPeriod(
Period::make('2021-01-01', '2021-02-01'),
$collectionOfProducts,

DE

$report—totalPrice();

In a way, you can think of event queries as projectors and projections
combined: instead of manually replaying events into a database, were
replaying them on the fly in memory.

Event queries aren’t the solution to all problems, but they are quite useful
to solve specific questions that only need a relatively small amount of
events and lots of flexibility. Also note that you're free to listen to multiple
events within the same event query, and that you can expose whatever
state you'd like.

---

# Pagina 82

TESTING

Event queries are isolated components, making them easy to test. All we
need to do is seed some events and assert that the correct result is
calculated:

/*x* @test x/
public function total_price_is_calculated(): void
{

$eventFactory = OrderCreatedFactory::new();

$eventFactory
—withTotalPrice(10_00)
—onDate('2021-01-11')
create();

$eventFactory
—withTotalPrice(15_00)
—onDate('2021-01-10')
create();

$eventFactory
—withTotalPrice(15_00)
—onDate('2021-02-10') // Should not be counted
create();

$collectionOfProducts = collect([/* .. */]);

$report = new EarningsForProductAndPeriod(
Period::make('2021-01-01', '2021-02-01'),
$collectionOfProducts,

DE

---

# Pagina 83

$this>assertEquals(25_00, $report—totalPrice())

We'll build upon the idea of event queries even further in a future chapter,
but first we're going to look at a crucial missing piece in order to manage
event flow.

---

# Pagina 84

CHAPTER 8
REACTORS

With stored events, projectors and event queries, we already have a basic
toolset to design an event-driven system. There's still something
important missing, though. Let's look at part of our event flow diagram
and discover what's wrong:

8. Reactors 83

---

# Pagina 85

Previously, we said that product inventory would be updated whenever a
customer adds an item to a cart. That poses the question: how do we
make sure this actually happens? In essence, we need a way to
automatically react when an event happens to continue the flow. As
you've guessed from the title, these kinds of classes are called reactors.
Other popular names for the same concept are “process manager” or
“policy”; sometimes you can see them being used to create “sagas”, a
topic we'll touch in another chapter. I’m making sure to list all these
names, because depending on what literature you read or framework you
use, they are named differently.

The idea is always the same, though: these classes provide a mechanism
to keep the event flow going without user interactions. In this chapter,
we'll build some reactors together and discover what they allow us to do.
First, we'll have to make a few changes to our diagram.

---

# Pagina 86

Let's start by adding actions to it: the classes that triggered the events.
You'll note that often the action name and event name are similar to each
other.

RemoveProduct

AddProduct
Inventory

Inventory

Initialize
Cart

Add
CartItem

Remove
CartItem
Checkout
Cart

Even though the names are related, it's important to understand the
differences between them: actions are used to set up and prepare the
scene, while events are a statement that something happened in our
system. You could say that actions are the “user interface” for developers
who are building controllers, jobs, etc.; it's a way to reach into the
underlying system.

8. Reactors 85

---

# Pagina 87

Also note that according to the official event storming grammar, the blue
cards should be called “commands”. We'll discuss the differences
between actions and commands in chapter 14. For now, we can assume
they are the same.

Speaking of developers using actions in controllers: there's another type
of sticky note we're going to add to our diagram. These ones are used to
visualize where or by who actions are triggered. This could, for example,
be a user sending an HTTP request via a controller:

AddProduct RemoveProduct

P Initialize
Cart

Add
CartItem

Remove
CartItem
a | |

Checkout
Cart

8. Reactors 86

---

# Pagina 88

It's pretty clear that all cart events are the direct result of a user clicking a
button somewhere on the website. So what about managing product
inventory? Every time an item gets added or removed, we should update
the inventory accordingly. These are the places we'll use reactors.

Reactors are actually nothing more than normal event listeners. Unlike
projectors, reactors won't be replayed, so they are only run once after an
event is dispatched. This is the perfect mechanism for triggering an event
automatically after another one, in our case: updating the inventory after
an item was added or removed.

---

# Pagina 89

First, we're going to complete our diagram further, and then we'll code our
first reactor. The convention within event storming is to use purple notes
for these types of automatic processes that trigger something else. If you
say “when this happened, then that should happen next”, you should use

a purple note.
InventoryFor
AddedCartItem AddProduct
Reactor Inventory
LÌ
InventoryFor RemoveProduct
RemovedCartItem Inventory
Reactor
Initialize
Cart
Add
CartItem

Remove
CartItem

Checkout
Cart

As you can see, | prefer to use very clear names here, even though they
are a bit longer. | find it essential for a name to be absolutely clear about
what it does: “this is the reactor that handles inventory updates when a
cart item is added” seems to me like the best description possible.

8. Reactors 88

---

# Pagina 90

We'll also add some arrows between the events and the corresponding
reactors to clarify this flow:

InventoryFor
AddedCartItem
Reactor

InventoryFor
RemovedCartItem
Reactor

8. Reactors

89

---

# Pagina 91

Now that we know the flow of our event diagram, we're going to write the
actual code. Let's start with an empty reactor class:

namespace App\Inventory\Reactors;

use Spatie\EventSourcing\EventHandlers\Reactors\Reactor;

class InventoryForAddedCartItemReactor extends Reactor
{
}

Technically, it’s possible to have several listeners in one reactor, but
because they are such a crucial part in managing the process flow, | find
it best to only have one listener per reactor. In this case: we want to listen
for the CartItemAdded event, and remove available inventory as the
result.

class InventoryForAddedCartItemReactor extends Reactor
{
public function onCartItemAdded(
CartItemAdded $cartItemAdded
): void {
$product = Product::find($cartItemAdded—productUuid);

(new RemoveProductInventory)(
$product,
$cartItemAdded—amount,

DE

If we were to describe this reactor, we'd say something like “when a cart
item is added, we'll look up the product associated with that cart item and
remove its inventory”.

---

# Pagina 92

This is a very simple example, though. Let's make it a bit more interesting.
Let's say not every product has inventory, instead some have an endless
supply (think about digital products). You can check for these kinds of
conditions in a reactor and act accordingly:

class InventoryForAddedCartItemReactor extends Reactor
{
public function onCartItemAdded(
CartItemAdded $cartItemAdded
): void {
$product = Product:: find($cartItemAdded—productUuid);

if (! $product+hasInventory()) {
return;

(new RemoveProductInventory) (
$product,
$cartItemAdded—amount,

Ng

---

# Pagina 93

While moving the event flow forward is a crucial task of reactors, they can
handle other things as well. Imagine you have to send a mail to the
customer as the result of the OrderCompleted event; you wouldn't want
this mail to be re-sent every time events were replayed. It only needs to
happen once, and that’s exactly what we'd use a reactor for. Such a
reactor would look like this:

class MailCompletedOrderReactor extends Reactor
{
public function onOrderCompleted(
OrderCompleted $orderCompleted
): void {
$order = Order:: find($orderCompleted—orderUuid);

$order-customer+>notify(new OrderCompletedMail($order));

---

# Pagina 94

TESTING

Testing reactors on their own is very similar to unit testing projectors: we
can manually make a reactor instance, and pass it an event. It could look
something like this:

public function a_mail_is_sent_after_completing_the_order()

{

Notification::fake();

$event = OrderCompletedFactory ::new()—create();
$reactor = new MailCompleted0rderReactor();
$reactor->onOrderCompleted($event);

$order = Order::find($orderCompleted>orderUuid);

Notification:: assertSentTo(
[$order>customer],
OrderCompletedMail::class

DE

Note that reactors will probably always deal with side effects and that's
why faking or mocking will be crucial with them. There's a specific issue
with that when it comes to using actions: they are difficult to mock. We'll
discuss these shortcomings in the command bus chapter.

Besides testing the reactor itself, we also want to test whether it handles
the right event. | prefer to write a few integration tests to check whether
the whole flow works. I'll show how to write such tests at the end of the
next chapter, because it brings everything together.

---

# Pagina 95

As you can imagine, reactors are an indispensable part of our event-
driven toolset. They make complex process flows possible and still allow
for a decoupled, event-driven system.

There is one more missing piece we need to look at in-depth, and that
one we'll cover in the next chapter.

---

# Pagina 96

AGGREGATE ROOTS

A common use case in any application is to make decisions based on
state. For example: “a cart cannot be checked out when it's empty” or “a
cart should at least have $20 in it before free shipping”. We should
discuss where we're going to handle these kinds of business rules.

Until now, we've been interacting with aggregates and their related
projections via actions, so they are probably the first idea that comes to
mind on where to handle business logic. It's not the ideal place, though:
actions are already concerned with translating user input to structured
data that our events can work with. As well as that, this approach would
spread core business functionality across several classes and often result
in code duplication.

Let's entertain the idea of having one entry point into our aggregate, one
that knows about all business rules and can interact with the underlying
code. The DDD community calls this concept an aggregate root. Here's
Martin Fowler again, explaining them:

An aggregate will have one of its component objects be the aggregate
root. Any references from outside the aggregate should only go to the
aggregate root. The root can thus ensure the integrity of the aggregate
as a whole.

---

# Pagina 97

We can still use actions as a way to interact with the aggregate root, but
the aggregate root is the core component to interact with.

Let's look at an example: “a cart cannot be checked out if there are no
items in it”. Originally, the CheckoutCart action would have looked
something like this:

class CheckoutCart

{
public function __invoke(Cart $cart): Cart
{
(new CartCheckedOut(
cartUuid: $cartUuid,
date: now(),
))+handLe();
return $cart—refresh();
}

---

# Pagina 98

Let's start by creating our first aggregate root and move some code
around. This is the CartAggregateRoot:

namespace App\Cart;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;

class CartAggregateRoot extends AggregateRoot

{
public function checkout(): self
{
$this+>recordThat(new CartCheckedOut(
cartUuid: $this-uuvid(),
date: now(),
));
return $this;
}
}

The first thing to note is that CartAggregateRoot extends from the
abstract AggregateRoot class. Similar to projectors and reactors, this
class adds basic functionality in dealing with events. Specifically, it adds
a recordThat() method which we should use instead of calling handle()
directly on the event.

On top of storing and dispatching events, recordThat() does one more
thing: it automatically adds a UUID to the events it’s recording. This UUID
has a very important purpose, so let's discuss it in depth.

Every cart has its own unique identifier. We've seen before that we
generate a UUID when calling the InitializeCart action, and pass that
UUID to our CartInitialized event. In the end there's a projector that
uses this UUID and creates a new Cart projection with it.

---

# Pagina 99

Does this UUID only represent the identity of the Cart projection, or does
it represent something more? When we think about the meaning of “a
cart”, we could say it's more than only its projection. “A cart” is the result
of a stream of events, where a Cart projection is simply one of the side
effects of that event stream. Our cart isn’t just one row in a database with
a UUID - it’s a collection of events and projections. It's this collection that
we call the “aggregate”, so naturally the UUID for “a cart” doesn't only
identify one projection, but the aggregate as a whole. It's the aggregate
root that stores this UUID and automatically attaches it to all recorded
events.

So, where does this UUID come from? Exactly the same place as before:
it's generated in the action when initializing the cart. Instead of directly
passing it to events, we use it to retrieve an aggregate root:

class InitializeCart

{
public function __invoke(Customer $customer): Cart

{
$cartUuid = vuvid();
$cartAggregateRoot = CartAggregateRoot :: retrieve(
$cartUuid
DE
MI ca

return Cart::find($cartUuvid);

---

# Pagina 100

If the UUID of an aggregate root is attached to all of its events, that
means we can also retrieve the previously stored events from the
database for that aggregate root. Those events can be replayed internally
every time an aggregate root is retrieved. Does that sound familiar? It's
exactly what we did with event queries.

There's one important difference, though: event queries are used to query
the existing events; they represent a read-only model of an event stream.
However, aggregate roots will use those previous events to make new
decisions, which means that an aggregate root's state shouldn’t be
tampered with from the outside.

Let's look again at our checkout method: we're not allowed to continue if a
cart is empty. Instead of querying projections to determine whether our
business rules are valid, we can look at the events themselves. Every time
an item gets added, we'll keep track of it in our aggregate root. Every time
one gets removed, we'll do the same.

---

# Pagina 101

Tracking such changes to build its internal state is done in separate
protected methods on the aggregate root. You don't need to handle every
event if it's not necessary, and you have the flexibility to make changes to
an aggregate root's internal state whenever you want: nothing is
persisted, so you don't have to worry about data migrations. Let's imagine
two more methods on our CartAggregateRoot: addItem and removeltem:

class CartAggregateRoot extends AggregateRoot
{
M ca

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
$this+recordThat(new CartItemAdded(
cartItemUuid: $cartItemUuid,
productUuid: $product—uuid,
amount: $amount,

;
return $this;
public function removeItem(CartItem $cartItem): self
{
// Check whether the item actually exists in this Cart..
$this+recordThat(new CartItemRemoved(
cartItemUuid: $cartItem—uuid,

));

return $this;

---

# Pagina 102

These two methods record the events, but they don't apply to any state.
Remember that an aggregate root is rebuilt from scratch every time it's
retrieved, so we must split “recording events” and “managing state”. When
replaying events, only the state-related methods should be called, not the
original event recording.

These listener methods are exactly what you'd expect them to be, just
like with event queries:

class CartAggregateRoot extends AggregateRoot

{
Wo
private array $cartItems = [];
protected function onItemAdded(
CartItemAdded $event
): void {
$this cartItems[$eventcartItemUuid] = true;
}
protected function onItemRemoved(
CartItemRemoved $event
): void {
unset ($this>cartItems[$eventcartItemUuid]);
}
}

In our case, we only need to know whether a cart is empty or not.
Keeping track of added items via a simple array does the job.

---

# Pagina 103

Let's go back to our checkout() method now. Here we can do a check on
whether the cart is empty or not:

class CartAggregateRoot extends AggregateRoot
{
MI ca

public function checkout(): self

{
if (count($this>items) = 0) {
throw new EmptyCartException();
}
$this+>recordThat(new CartCheckedOut(
date: now(),
));
return $this;
}

---

# Pagina 104

And let's not forget to check whether a cart item actually exists before
removing it too (we skipped over that part at first because we didn't have
our local state yet):

class CartAggregateRoot extends AggregateRoot

{
Ml ca
public function removeItem(CartItem $cartItem): self
{
if (! isset($this>items[$cartItem->uvid])) {
throw new CartItemNotFound();
}
$this>recordThat(new CartItemRemoved(
cartItemUvid: $cartItem—uuid,
));
return $this;
}
}

Note how we throw exceptions from our aggregate roots to indicate
something is wrong. It isn’t an aggregate root’s task to determine how an
invalid operation is handled. It should only signify that something is
wrong. The developer should handle these exceptions on another level.

In some cases, exceptions are merely there to prevent a truly invalid
operation from happening, which only would occur if the developer made
a mistake during coding. These kinds of exceptions are fine to hard-crash
since they should be properly handled before deploying. You can think of
those exceptions as a last line of defence against ourselves, when we
need to come back to a codebase months, maybe even years after we
originally worked in it. It's plausible that we forget some intricate details of
our system over time, and it's good to know there's a safety net in place.

---

# Pagina 105

Other exceptions have valid feedback for the user, though. For example, a
cart that cannot be checked out because it's empty, should be
communicated to the user. Controllers can catch those exceptions, and
add, for example, validation errors or flash messages to get the feedback
back to the user. What's most important is that the aggregate root
detected the problem and didn't have to worry about how to handle it.

In essence, we can think of our aggregate root as a state machine: it
keeps track of state internally, and can make decisions based on that
state, such as whether an exception is thrown or whether an event is
recorded. Whenever we retrieve an aggregate root, its state is restored
based on the previous events. This is also called reconstitution, which
could be considered as “rebuilding”.

---

# Pagina 106

| mentioned that the aggregate root's UUID is automatically added to its
recorded events. Let's return to our CartProjector and see how we can

access it:

class CartProjector extends Projector

{

MI

public function onCartCheckedOut(
CartCheckedOut $event
): void {
$cart = Cart::find($event->aggregateRootUuid());

$cartwriteable()update([
'state' = CheckedOutCartState:: class,
'checked_out_at' = $event—date,

1);

Every event that's recorded within an aggregate root will have this
aggregateRootUuid() method. While it's a handy shorthand, it sometimes

might become difficult to know where a specific event was recorded and

thus what aggregate root it's linked to.

---

# Pagina 107

Personally, | find it easier to explicitly store the aggregate root UUID on
the event and give it a proper name, like so:

class CartCheckedOQut extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public Carbon $date,
d{
}
}

You can fill in the cart UUID from within the aggregate root when
recording the event by using the uuid() method.

class CartAggregateRoot extends AggregateRoot
{
HM

public function checkout(): self

{
if (count($this>items) == 0) {
throw new EmptyCartException();

$this+recordThat(new CartCheckedOut(
cartUuid: $this—-uuid(),
date: now(),

;

return $this;

---

# Pagina 108

Feel free to use whatever style fits you and your team the best.

There's one more thing to mention: how to use these aggregate roots
from the outside. It's actually pretty straightforward; here’s an example of
using it in the CheckoutCart action:

class CheckoutCart

{

public function __invoke(Cart $cart): Cart

{
$cartAggregateRoot = CartAggregateRoot::retrieve(

$cart>uvid

DE
$cartAggregateRoot—checkout()—persist();
return $cart—refresh();

}

---

# Pagina 109

Note the persist() method on the aggregate root: the aggregate root
will hold off on storing events and dispatching them to the outside until
persist() called. Persisting makes sure you're only storing events when
all business rules have been checked. Take, for example, an action to add
multiple items at once:

class AddCartItems
{
public function __invoke(
Cart $cart,
Product ...$products
): Cart {
$cartAggregateRoot = CartAggregateRoot::retrieve(
$cart—uuid

DE

foreach ($products as $product) {
$cartAggregateRoot>addItem(
cartItemUuid: uvuid(),
product: $product,
amount: 1,

DE

$cartAggregateRoot—persist();

return $cart—refresh();

If we were adding ten products and there was a problem when adding the
third one, we wouldn't want some events to have been stored and some
not. That’s the safety we get from using persist().

---

# Pagina 110

TESTING

Testing aggregate roots can be done on several levels. Since they contain
your application’s core functionality, it's crucial to test them right.

First, there's unit testing: testing aggregate roots in isolation. The event
sourcing package has built-in support for these kinds of tests by allowing
you to create an aggregate root fake. These kinds of fakes add useful test
methods to do assertions on recorded events, but also won't trigger any
side effects like reactors or projectors.

The idea of such tests is as follows:

e set up the aggregate root fake with a set of previously recorded
events;

e do something with the aggregate root;

e assert that either exceptions were thrown or new events were
recorded.

---

# Pagina 111

Here's one example, but remember to check out the test suite in the shop
package as well:

/*x* @test x/
public function can_add_item(): void
{
CartAggregateRoot :: fake(self :: CART_UUID)
+given([
$this+>cartInitializedFactory>create(),
1)
when(function (CartAggregateRoot $cartAggregateRoot) {
$cartAggregateRoot->addItem(new AddCartItem(
self ::CART_UUID,
self::CART_ITEM_UUID,
$this+product,
1
));
})
—assertRecorded([
$thiscartItemAddedFactory—create(),
IDE

Aggregate root fakes are a powerful tool for writing tests, so make sure to
read the documentation of the event sourcing package when you're going
to use them.

---

# Pagina 112

Next, there are integration tests that check whether the flow works as a
whole. | like to start with actions in these kinds of tests and assert that
projections and other expected side effects are correctly handled.

/*x* @test x/
public function test_add_item(): void

{
$product = ProductFactory ::new()—create();
$cartItem = (new AddCartItemAction)(
cart: $this cart,
product: $product,
amount: $amount,
DE
$thisassertEquals(1, $this>cart—refresh() items count());
$thisassertTrue($cartItem—product—is($product));
}

Remember that you don't need redundant tests but also that your aim is
to cover as much code as possible. You'll need to balance the number of
unit tests and integration tests throughout your project. Unfortunately,
there's no fixed formula to determine whether you need to write a unit
test, integration test, or a combination of both. You'll have to make these
kinds of decisions on a case-by-case basis.

| find though, that aiming for as much coverage with as little as possible
overlap between unit tests and integration tests is often a great way to
start.

---

# Pagina 113

ADVANCED
PATTERNS

Now that we understand our basic building
blocks — the event bus, events, projectors,
event queries, reactors and aggregate
roots — it's time to start applying them to
real-world examples. You know from
experience that the real-world is always

significantly more difficult to comprehend
compared to examples in isolation.

We'll still work with our example project, but
we're going to address real-world problems
I've encountered in real-world projects.

This is the part where you'll actually learn
what it feels like to use event sourcing in
practice, outside of a book.

---

# Pagina 114

STATE MANAGEMENT IN AGGREGATE ROOTS

Using aggregate roots as the place to bundle business logic has many
benefits, but they also have the potential to become large and complex.
During the next two chapters, we'll discuss ways to prevent such
problems from happening and to keep aggregate roots concise and
maintainable.

---

# Pagina 115

As we've discovered in the previous chapter, aggregate roots are, in
essence, a state machine, and one common issue that causes aggregate
roots to grow is state management. Something that often comes with
state management is checking whether an action may be performed in
the current state which is a common use case in aggregate roots. For
example, you might want to know whether a cart is checked out or not or
whether it is empty or not. Early in my programming career, | often used
booleans to represent this kind of state:

class CartAggregateRoot extends AggregateRoot

{
private bool $pending = true;
private bool $checkedOut = false;
private bool $failed = false;
private bool $paid = false;
Wo

}

Managing such boolean flags becomes a bit of a hassle. Even this small
example already allows for 2%4 — that is 16 possibilities. In a recent
project of mine, we identified 7 possible boolean flags in one aggregate
root, resulting in 128 different combinations. Mind you, not all 128
combinations made sense, but can you imagine having to deal with all of
those possibilities in your head?

You can see why it's best to avoid boolean flags to represent state,
especially in aggregate roots. We're going to discuss two alternative ways
to deal with state and to avoid the problems that come with boolean
flags.

---

# Pagina 116

The first solution is to represent state as a single field with several
possible values. You could use a string field or an enum. With enums
available as of PHP 8.1, I'm going to use them in our example:

enum CartStatus {
case pending;
case checkedOut;
case failed;
case paid;

Our aggregate root would look like this:

class CartAggregateRoot extends AggregateRoot
{

private CartStatus $status;

public function __construct()
{

$thisstatus = CartStatus:: pending;

---

# Pagina 117

By setting a state in the constructor, we make sure this aggregate root
always has a valid state as soon as it exists. Whenever events are
applied, we can change the state of this aggregate root accordingly:

class CartAggregateRoot extends AggregateRoot

{
VA
protected function applyCheckedOut(
CartCheckedOut $event
): void {
$this status = CartStatus::checked0ut;
}
protected function applyFailed(
CartFailed $event
): void {
$this status = CartStatus:: failed;
}
protected function applyPaid(
CartPaid $event
): void {
$this status = CartStatus:: paid;
}
}

Every time an aggregate root is retrieved and its events are reconstituted,
our state will be automatically be updated to the current one.

---

# Pagina 118

Thanks to this state field, we can now write simple checks instead of
micromanaging boolean flags:

class CartAggregateRoot extends AggregateRoot
{
MI ca

public function addItem(/* .. x/): self

{
if (! $this>status = CartStatus::pending) {
throw new InvalidCartStatus();
}
W «x
}

public function checkout(/* .. x/): self

{
if (! $this>status = CartStatus::pending) {
throw new InvalidCartStatus();
}
Wo
}

public function pay(/* .. */): self

{
if (! $thisostatus == CartStatus::checked0ut) {
throw new InvalidCartStatus();
}
Wo
}

10. State Management in Aggregate Roots

117

---

# Pagina 119

public function fail(/* .. x/): self

{
if (! $thiststatus == CartStatus::checkedOut) {
throw new InvalidCartStatus();
}
Wo
}

While a single state field works fine in many situations, there are cases
that require a more complex solution. Imagine our cart has a special kind
of state: it can be locked by an admin user. Being locked means that no
items can be added or removed anymore, but the cart can still be
checked out. In addition, if a cart payment fails when it’s locked, it should
stay in its failed state whereas it should transition back to pending if the
cart wasn't locked.

We could model this locking mechanism as a boolean, combining that one
with our existing state field and it would probably work fine in this case.
But can you imagine a few more such rules popping up? If that's the case,
you'll be needing a more robust solution to prevent boolean flags from
polluting your aggregate root once more. To do this, we'll use the state
pattern. Using the state pattern, we represent each state with a
dedicated class, and each of those classes can model the business rules
unique to that state.

---

# Pagina 120

We'll start by making changes to our aggregate root. By doing so, we'll
get an idea of what kind of functionality our state classes should provide.
| like working backwards in this case to prevent making the solution more
complex than it needs to be. So first, we'll write some failing code in our
aggregate root and afterwards fix it by building our state classes.

There are a few interesting use cases that our aggregate root should
support:

e locking a cart;

e determining whether adding an item is allowed based on the lock state;
and

e deciding what the next state should be after failing a cart, also based
on the lock state.

We'll look at those three scenarios in isolation. First, let’s set up our
aggregate root and take it from there:

class CartAggregateRoot extends AggregateRoot
{
private CartState $state;

public function applyLock(CartLocked $event): void
{

// We should mark our current state as locked

public function addItem(/* .. x/): self
{
// Are we allowed to make changes to the cart?
if (! $this>state-+changesAlLlowed()) {
throw new CannotChangeCart();

---

# Pagina 121

protected function applyFailed(CartFailed $event): void
{
// Do we transition to pending or failed?
$thiststate = $this>state+>nextState();

Having started from our aggregate root, it's clear that our state needs to
provide at least two methods: changesAllowed() and nextState(). We're
at the point where we can create an abstract CartState class:

abstract class CartState

{

abstract public function changesAllowed(): bool;

abstract public function nextState(): CartState;

Next, we implement this class for all our states, four in total:

class Pending extends CartState

{
public function changesAllowed(): bool
{
return true;
}
public function nextState(): CartState
{
return new CheckedOut();
}
}

Roots 120

---

# Pagina 122

class CheckedOut extends CartState

{
public function changesAllowed(): bool
{

return false;

public function nextState(): CartState
{

return new Paid();

class Paid extends CartState

{
public function changesAllowed(): bool
{
return false;
}
public function nextState(): CartState
{
return new Paid();
}
}

10. State Management in Aggregate Roots

121

---

# Pagina 123

class Failed extends CartState

{
public function changesAllowed(): bool
{
return false;
}
public function nextState(): CartState
{
return new Failed();
}
}

Some implementations are straightforward: a paid cart should never be
allowed to change anymore and neither should a checked out cart. But in
the pending state, we should keep track of the locked state as well;
likewise, the failed state needs to determine the next one based on this
locked state.

Let's model the locked state with a class as well and call it
CartLockState. It has two implementations: Locked and Unlocked with
the same methods as CartState:

abstract class CartLockState
{
abstract public function changesAllowed(): bool;

abstract public function nextState(): CartState;

---

# Pagina 124

class Locked extends CartLockState

{
public function changesAllowed(): bool
{

return false;

public function nextState(): CartState
{

return new Failed();

class Unlocked extends CartLockState

{
public function changesAllowed(): bool
{

return true;

public function nextState(): CartState
{

return new Pending();

10. State Management in Aggregate Roots

123

---

# Pagina 125

Next we combine CartState and CartLockState together: every
CartState will get an internal CartLockState as well:

abstract class CartState

{
public function __construct(
protected CartLockState $lockState
) {
}
M
}

Don't forget to change all existing nextState() implementations as well
because we now need to pass the lock state whenever creating a new
cart state.

Finally, we can use the lock state to determine what should happen in
Pending and Failed:

class Pending extends CartState

{
public function changesAllowed(): bool
{
return $this+lockState-+changesAllowed();
}
VE

---

# Pagina 126

class Failed extends CartState

{
Mv
public function nextState(): CartState
{
return $this>lockState->nextState();
}
}

We're not done yet, though. Let's go back to our aggregate root to glue
everything together:

class CartAggregateRoot extends AggregateRoot

{
private CartState $state;
public function __construct()
{
$this+>state = new Pending(new Unlocked());
}
public function applyLock(CartLocked $event): void
{
// We should mark our current state as Locked
$this>state = $this>state+Llocked();
}
}

10. State Management in Aggregate Roots

125

---

# Pagina 127

Our initial state will be Pending and Unlocked. Whenever we apply the
CartLocked event, we update the current state and change its lock state
to Locked. In order to do so, we've added one more method to CartState
as a way to toggle the locked state:

abstract class CartState

{
775
public function locked(): self
{
$clone = clone $this;
$clone+>LlockState = new Locked();
return $clone;
}
}
TESTING

The state flow in aggregate roots is one of the most crucial parts of your
application and should be tested thoroughly. Whether we use state
enums or apply the state pattern, it's still the aggregate root that requires
most testing; implementing states is merely a small implementation detail.

So either way, you'd write normal aggregate root tests like we've seen
before; and test which events are triggered and which not, based on the
aggregate root's state.

You can imagine how this indirect approach to testing states isn't always
ideal. We'll come back to states in the chapter after the next one and
discuss how to model and test dedicated state machines. But we need to
cover another topic first in order to understand state machines.

---

# Pagina 128

In these examples, I’ve only shown the relevant parts to understand how
states and the state pattern are used. If you want to see the full picture,
make sure to check out the demo application.

Whether you use simple enum-like statuses or state classes is up to you,
both have their own up or downsides. I'd definitely recommend starting
with the simpler approach and use an enum state and refactor when
needed.

In the next chapter, we'll continue to explore how we can simplify complex
aggregate roots by splitting them into several parts.

---

# Pagina 129

AGGREGATE PARTIALS

This chapter will focus on splitting an aggregate root into several smaller
pieces. At all times, we'll respect the rule to only have one entry point into
our aggregate — the aggregate root — but we'll allow an aggregate to be
split internally into different parts. Those parts are called aggregate
entities or aggregate partials. Please note that, in the latest version of
the event sourcing package, we've decided to use the name “aggregate
partials” in order to avoid confusion with entities in DDD.

Sooner or later, you'll notice that aggregate roots start to grow, even
when state management is moved to separate classes. The reality is that
many business processes are complex and require us to write more than
a few lines of code. Even within the same aggregate (a cart for example)
there's already the potential for it to grow larger than you'd want.

Aggregate partials help solve this problem by moving away parts of an
aggregate root to dedicated classes. So what exactly can be extracted
away? The good news is that you can always make these decisions later
in the development process. It's extremely easy to refactor an aggregate
root to partials, even when the project is already in production.

---

# Pagina 130

As an example, we're going to make a dedicated partial class that
manages cart items. It would look something like this:

namespace Spatie\Shop\Cart\Partials;

use Spatie\EventSourcing\AggregateRoots\AggregatePartial;

class CartItems extends AggregatePartial

{
private array $cartItems = [];
public function isEmpty(): bool
{
return count($this>cartItems) = 0;
}
}

The power of partials is that they work almost exactly the same way as
aggregate roots: they can record and apply events and build their internal
state from reconstituted events.

---

# Pagina 131

This means that we can move all item-related code from our
CartAggregateRoot to our newly created CartItems class:

class CartItems extends AggregatePartial
{
MI ca

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
$this+>recordThat(new CartItemAdded(
cartItemUvid: $cartItemUvid,
productUuid: $product—uuid,
amount: $amount,

));

return $this;

protected function applyCartItemAdded(
CartItemAdded $cartItemAdded
): void {
$this+>cartItems[$cartItemAdded->cartItemUvid] = null;

---

# Pagina 132

public function removelItem(
CartItem $cartItem
): self {
$exists = array_key_exists(
$cartItem—uuid,
$this>cartItems,
DE

if (! $exists) {
throw new UnknownCartItem();

$this>recordThat(new CartItemRemoved(
cartUuid: $this>aggregateRootUuid(),
cartItemUvid: $cartItem—uuid,

));

return $this;

protected function applyCartItemRemoved(
CartItemRemoved $cartItemRemoved

): void {
unset($this+>cartItems[$cartItemRemoved>cartItemUvid]);

Let's note a few things:

* $thisrecordThat() is available, just like on aggregate roots;

e apply methods also work just like aggregate roots; and finally

e since a partial is linked to an aggregate root (the aggregate root is
passed to the partial when constructing it), it can access its UUID using
$this-aggregateRootUuid().

---

# Pagina 133

Next we need to change our aggregate root. Since it is still the entry point
for all code living outside the aggregate, we'll need to provide the
addItem() and removeltem() methods on it as well, but they will do
nothing more than to use the underlying CartItems partial instead:

class CartAggregateRoot extends AggregateRoot
{

protected CartItems $cartItems;

public function __construct()

{

$this+>cartItems = new CartItems($this);

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
if (! $this>state-+changesAlLlowed()) {
throw new CartCannotBeChanged();

$this>cartItems>addItem(
$cartItemUuid,
$product,
$amount,

DE

return $this;

---

# Pagina 134

public function removelItem(
CartItem $cartItem
): self {
if (! $this->state-+>changesAlLlowed()) {
throw new CartCannotBeChanged();

$this>cartItems>removelItem($cartItem);

return $this;

Ml

Again, let's make a few observations:

e the $cartItems variable needs to be protected in order for the package
to be able to access it;

e for this example, we're keeping state checks in our aggregate root.
You're allowed to create a dedicated state for individual partials as well
if needed.

---

# Pagina 135

The final piece of the puzzle is exposing state between partials and
aggregate roots. As we've discussed before, it's not desirable to expose
an aggregate root's state to the outside, but it’s perfectly fine to use it
within its own internal aggregate. Unfortunately, PHP has no way of
enforcing “friend classes” that can, for example, access protected
properties or methods. That means that we'll need to provide public
getters in order to read state between an aggregate root and its partials.
We've already added such a method called isEmpty() on CartItems, and
can use it in our aggregate root like so:

class CartAggregateRoot extends AggregateRoot

{
Wo
public function checkout(
CartCheckoutData $cartCheckoutData
): self {
if ($this>cartItems>isEmpty()) {
throw new CartIsEmpty();
}
Ww
}
}

If you want to pass state the other way around (from the aggregate root
to a partial) you could either add getters on the aggregate root and
remember to only use them internally, or you can pass an aggregate’s
state to its partials every time you're calling one of the partial methods.
Personally, | prefer the second approach so that we can avoid public
getters from being abused.

---

# Pagina 136

TESTING

Since aggregate partials are an internal implementation detail of the
aggregate, your aggregate root tests will keep working just like before.
You can still fake the aggregate root and observe recorded events like
you're used to. This makes refactoring to partials extremely simple since
you don't need to change any tests.

/*x* @test x/
public function can_add_item()
{
CartAggregateRoot :: fake(self :: CART_UUID)
given([
$this>cartInitializedFactory—create(),
1)
—when(function (CartAggregateRoot $cartAggregateRoot) {
$cartAggregateRoot>addItem(
self :: CART_ITEM_UUID,
$this—product,
1
);
})
+assertRecorded([
$this>cartItemAddedFactory—create(),
IDE

---

# Pagina 137

It's also possible to test partials in isolation by using
AggregatePartial::fake(). By doing so, you don't need to worry about
setting up a real aggregate root and can use the partial as-is.

class CartItemsTest extends TestCase

{
private const CART_ITEM_UUID = 'cart-item-uuid';
/*x* @test x/
public function test_is_empty()
{
$cartItems = CartItems:: fake();
$this>assertTrue($cartItems->isEmpty());
$product = ProductFactory ::new()—create();
$cartItems>addItem(
self ::CART_ITEM_UVID,
$product,
1
DE
$this+assertFalse($cartItems->isEmpty());
}
}

Faking partials can be useful if there are lots of little details within a
partial's flow that would take lots of setup work if you'd test them on the
aggregate root level. You'll still have to test the correct use of partials
from the aggregate root’s perspective though.

---

# Pagina 138

Partials are a useful technique in keeping aggregates maintainable. The
way events are applied on them can reduce lots of boilerplate code,
especially if you're using commands, which we'll cover soon. Remember
that you shouldn't overcomplicate your design upfront. It’s super simple to
refactor an aggregate root to several partials throughout the project.
Because we have such a simple and versatile solution, it allows our code
to grow together with the project over time, while keeping it all
maintainable.

Let's once more stress that partials are nothing more than a way of
structuring code in order to keep it maintainable. You could also use
traits, entities and value objects or standalone classes to keep your
aggregate roots small. What I’ve found useful with partials is that they are
also event-driven by design, making them easy to understand in an
event-driven context.

---

# Pagina 139

STATE MACHINES WITH AGGREGATE PARTIALS

We will bring the knowledge of the previous two chapters together and
use aggregate partials to build a state machine. While the state pattern is
useful in many scenarios, you might not like how it spreads state-related
logic across several classes. Now that we know how partials work, we
can create one dedicated to managing an aggregate's state instead.

We start by making a CartStateMachine; this is an partial class:

class CartStateMachine extends AggregatePartial
{
private CartStatus $cartStatus;

private CartLockStatus $lockStatus;
public function __construct(AggregateRoot $aggregateRoot)
{

parent ::__construct($aggregateRoot);

$thiscartStatus = CartStatus:: pending;
$thisLlockStatus = CartLockStatus:: unlocked;

---

# Pagina 140

Internally we keep track of the two relevant states we identified
previously: CartStatus and CartLockState; this time they are simple
enums again, since all functionality will be handled by our state machine:

enum CartStatus {
case pending;
case checkedOut;
case failed;
case paid;

enum CartLockStatus {
case locked;
case unlocked;

---

# Pagina 141

Next, we need a mechanism to move the state forward. When we used
the state pattern, we had a nextState() method on each state class. By

using partials, however, we can listen to aggregate events to change the
state:

class CartStateMachine extends AggregatePartial

{

M

public function applyCheckout(CartCheckedOut $event): void

{
$this+cartStatus = CartStatus::checked0ut;

public function applyLock(CartLocked $event): void

{
$this>lockStatus = CartLockStatus::locked;

public function applyUnlock(CartUnLocked $event): void

{
$this>lockStatus = CartLockStatus:: Locked;

public function applyFail(CartFailed $event): void
{
$thisocartStatus = $this>isLocked()
? CartStatus::failed()
: CartStatus::pending();

---

# Pagina 142

Next, we need some methods to read state from our state machine and
they look like this:

class CartStateMachine extends AggregatePartial

{
VUE
public function changesAllowed(): bool
{
return $thiscartState == CartState:: pending
&& $this+>lockState == CartLockState :: unlocked;
}
public function isLocked(): bool
{
return $this+>lockState == CartLockState:: locked;
}
public function canFail(): bool
{
return $thiscartState == CartState::checkedQ0ut;
}
}

12. State Machines with Aggregate Partials

141

---

# Pagina 143

And finally, we hook everything up in our aggregate root:

class CartAggregateRoot extends AggregateRoot

{

protected CartStateMachine $state;

public function _ construct()

{
$this>state = new CartStateMachine($this);

MI cs

public function checkout(/* .. x/): self
{
if (! $this->state+changesAlLowed()) {
throw new CartCannotBeChanged();

MI cs

public function removeItem(/* .. x/): self

{
if (! $this->state+changesAlLlowed()) {
throw new CartCannotBeChanged();

MI cs

12. State Machines with Aggregate Partials

142

---

# Pagina 144

public function addItem(/* .. x/): self
{
if (! $this>state-+>changesAlLlowed()) {
throw new CartCannotBeChanged();

MW

public function lock(): self

{
if ($thiststateisLocked()) {
throw new CartCannotBeLocked();
}
1]
}

public function unlock(): self

{
if (! $thissstateisLocked()) {
throw new CartCannotBeUnlocked();
}
1]
}

public function fail(): self

{
if (! $thiststateScanFail()) {
throw new CartCannotFail();
}
1]
}

12. State Machines with Aggregate Partials

143

---

# Pagina 145

We haven't done anything new compared to using the state pattern, but
using a partial as a state machine has some advantages:

* it's conceptually easier to understand since everything related to states
is kept in the same class;

* it's easier to test without dependencies; and

e it moves all state logic away from the aggregate root while still being
able to listen to events.

---

# Pagina 146

TESTING

As mentioned before: testing state machines in isolation is very simple.
You often have to test many state combinations, but each test will be only
two or three lines of code. Here are a few examples:

/*x* @test x/
public function changes_allowed_when_created()

{
$state = CartStateMachine:: fake();

$this+>assertTrue($state-changesAllowed());

/*x* @test x/
public function changes_not_allowed_when_checked_out()

{
$state = CartStateMachine:: fake();

$state-applyCheckout(
CartCheckedOutFactory :: new()—create()

DE

$this>assertFalse($state+>changesAllowed());

---

# Pagina 147

/*x* @test x/
public function failed_cart_that_is_locked_stays_failed()
{

$state = CartStateMachine:: fake();
$stateapplyLock(CartLockedFactory ::new()—create());
$state->applyFail(CartFailedFactory::new()>create());
$this>assertTrue($state->isFailed());

/*x* @test x/

public function
failed_cart_that_is_unlocked_transitions_back_to_pending()

{
$state = CartStateMachine:: fake();
$state->applyFail(CartFailedFactory::new()create());
$this>assertTrue($state-isPending());

}

Testing the state flow in isolation is very powerful. It's easy to cover all
possible scenarios and be sure your state machine works as intended
when it comes to state management. Remember that you'll also have to
test correct usage of your state machine within your aggregate root using
aggregate fakes, but you don't have to test all transition functionality on
the aggregate anymore - that's already handled by the state’s unit test.

We've now seen three ways to dealing with state: using a status enum,
using the state pattern or modelling an aggregate partial as a state
machine. | deliberately wanted to share all three with you since different
problems require different solutions.

---

# Pagina 148

Keep in mind that state management is one of the most crucial parts of
your application, so you should carefully think about which solution fits
your project's needs the best. You can, of course, switch strategies
between aggregates since there's no rule saying you should apply the
same pattern everywhere.

What's more, you'll always be able to switch between state management
strategies later if required easily. Since aggregate roots are reconstituted
on the fly and because their state lives in memory, you don’t have to
worry about a migration path when switching from the enum approach to,
for example, partials.

This in-memory flexibility is actually one of the benefits you'll come to
love with event sourcing.

---

# Pagina 149

THE COMMAND BUS

Up until this point, we have avoided a well-known paradigm in event-
driven systems. The reason is that we simply didn’t have a need for it,
mostly because all chapters up until now assumed we're working in a
single application with a linear program flow. In this chapter we'll look at
what we've missed - both the benefits that brings and also the added
difficulties. We're going to discuss commands and command handlers.

LUO

In a way, we've already used a concept similar to commands and handlers
since the beginning of this book - we called them “actions”. Both
commands and handlers have the same goals:

e to move business functionality away from entry points like controllers
or CLI commands; and
e visualise the intent of our code.

An action essentially encapsulates everything that’s needed for
something to happen in the application. From the outside — controllers or
CLI applications — we're not interested in how an action is performed,
rather we just want it to happen and return the correct result. As an
example, it's easier to say “add an item to a cart” instead of “retrieve the
cart aggregate root, add an item to it, persist it and then retrieve the
projected results”.

---

# Pagina 150

Commands serve the same purpose, but they differ to actions in that the
command and its handler are split into separate classes. Just like events,
commands are simple data objects, while their handler knows how to deal
with them. To map a command to its handler, there's a command bus in
between, just like the event bus.

Why the added complexity? This indirect approach offers the same
advantages as with events and an event bus: it splits our system in more
loosely coupled components that are easier to scale. Of course, your
project might not need this additional flexibility, which is why | waited to
bring it up until now. It's entirely possible that you'll never need a
command bus that, for example, can handle commands asynchronously
or dispatch them to other servers if you're building a distributed system.

---

# Pagina 151

Before further discussing the benefits and difficulties of a command bus,
let's see what it looks like in practice. Here's a command that adds an item
to a cart:

namespace Spatie\Shop\Cart\Commands;
use Spatie\Shop\Support\EventSourcing\Attributes\AggregateUuid;
use Spatie\Shop\Support\EventSourcing\Attributes\HandledBy;

use Spatie\Shop\Support\EventSourcing\Commands\Command;

#H HandledBy(CartAggregateRoot::class)]
class AddCartItem implements Command

{
public function __construct(
HAggregateUvid] public string $cartUuid,
public string $cartItemUuid,
public Product $product,
public int $amount,
) {
}
}

Note that you can checkout the command-bus branch of the demo app to
see it implemented for the cart aggregate.

You might have noticed that commands can be mapped automatically to
an aggregate root using attributes. This essentially makes the aggregate
method the command handler. This implementation was inspired by Axon,
a popular event sourcing framework in the Java world. It's a shortcut for
not having to manually write lots of handlers that always do the same
thing: retrieving an aggregate, calling a method and persisting the
changes.

---

# Pagina 152

Behind the scenes this command will be mapped to the
CartAggregateRoot, using the $cartUuid as the identifier. It will search for
a method on the aggregate root that handles this command based on its

type.

---

# Pagina 153

Here we arrived at an important advantage of using a command bus.
Commands also work with aggregate partials, which means that we don't
need a manual mapping between the aggregate root methods and the
partial methods anymore. Remember how we provided “proxy methods”
on the aggregate root in the previous chapter? They looked like this:

class CartAggregateRoot extends AggregateRoot
{

protected CartItems $cartItems;

Mv

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
Ul i
$this>cartItems>addItem(
$cartItemUuid,
$product,
$amount,

DE

return $this;

public function removelItem(
CartItem $cartItem

): self {
VAS

$this>cartItems>removeltem($cartItem) ;

return $this;

---

# Pagina 154

The command bus provided with the shop package is smart enough to
know that commands should also be passed to aggregate partials,
meaning we don’t need to provide those proxy methods anymore. Our
CartItems partial would look like this:

class CartItems extends AggregatePartial

{
VA
public function addItem(
AddCartItem $addCartItem
): self {
VA
}
public function removelItem(
RemoveCartItem $removeCartItem
): self {
VA
}
}

And CartAggregateRoot wouldn't need those additem() and

removeltem() anymore.

---

# Pagina 155

Whenever a command is dispatched, the command bus will automatically
resolve the correct handler method based on its attributes and the type
hint in the aggregate root (or one of its partials). So dispatching a
command becomes as trivial as this:

class CartController

{
public function addCartItem(
Request $request,
CommandBus $commandBus
): void {
$commandBus-+dispatch(new AddCartItem(
cartUuid: /* .. x/,
cartItemUuid: /* .. x/,
product: /* .. x/,
amount: /* .. */,
));
}
}

With the basics out of the way, there are a few more things we need to
discuss.

First, there's always a one-to-one mapping between commands and their
handlers. That's because a handler is allowed to return a result to indicate
that the command was successfully handled or not. However, working
with event-sourced aggregate roots as command handlers makes this a
little more difficult since aggregate roots themselves shouldn't return

---

# Pagina 156

anything. For example, we won't be able to directly return a result like a
projection; but we can throw exceptions to indicate that something went
wrong. You already know about the indirect character of an event-driven
design, so you know there are both benefits and downsides.

In practice, this means we'll have to resolve the expected result after
running a command manually:

class CartController
{
public function pay(
Request $request,
CommandBus $commandBus
): void {
$paymentUuid = PaymentUuid::make();

$commandBusdispatch(new PayCart(
cartUuid: /* .. */,
paymentUuid: $paymentUuid,

;

$payment = Payment:: find($paymentUuid) ;

Also, keep in mind that side effects of commands can be queued (like
projections or reactors, for example). That means we might not be able to
immediately return a result like with did in the example above. For
example, imagine that creating a payment involves communication with
an external payment provider. This might take a couple of seconds,
maybe even minutes.

---

# Pagina 157

Solving these kinds of issues require us to build our frontend with an
async mindset. A somewhat naive solution could be to wait in the
controller before returning:

class CartController
{
public function pay(
Request $request,
CommandBus $commandBus
): void {
$paymentUuid = PaymentUuid:: make();

$commandBus-dispatch(new PayCart(/* .. */));

while (! $payment = Payment::find($paymentUuid)) {
continue;

return $payment;

Though you could argue that this is a rather sketchy solution: what if the
external payment provider is currently unavailable? Will we simply wait for
a timeout error? That’s not a user-friendly solution. The better solution, in
this case, will depend on the business requirements, but most likely will
involve one of two things:

e client-side polling combined with a user-friendly loading screen until
the payment is processed; or

e using a form of async communication like email to let the client know
their payment is ready and can be paid.

---

# Pagina 158

You can see how there isn't a “technically correct” answer to these
questions, as all will depend on the business requirements. However, we
do know that our controller shouldn't wait to return a result. Instead, we'll
return the payment uuid so that the frontend can decide what to do with
it:

class CartController
{
public function pay(
Request $request,
CommandBus $commandBus
): void {
$paymentUuid = PaymentUuid:: make();

$commandBus-+dispatch(new PayCart(/* .. */));

return $paymentUuid;

Another detail worth noting is that commands should always have a
handler. If a command goes unhandled, we'll throw an exception. This is a
safety measure for programmers, as the indirect flow of these kinds of
systems might make it difficult to spot whether a command is actually
handled or not.

With the basics out of the way, there are some more things to tell about
using command buses. First, there’s always a one-to-one mapping
between commands and their handlers. That’s because a handler is
allowed to return a result to indicate that the command was handled or
not. If we're working with event-sourced aggregate roots, we won't be

---

# Pagina 159

able to return a result like a projection directly; but we can throw
exceptions to indicate that something went wrong.

Next, command busses also support middleware. Middleware allows us
to hook into the command bus flow and add all kind of functionality. For
example, you could log every command that's dispatched. Such a
middleware would look something like this:

use Spatie\EventSourcing\Commands\Middleware;

class LogMiddleware implements Middleware
{
public function handle(
object $command,
Closure $next
): mixed {

$commandClass = $command::class;

\Log::info("Command {$commandClass} was dispatched.");

return $next($command);

---

# Pagina 160

Adding a middleware to the command bus should be done when
registering it in the dependency container:

class AppServiceProvider extends ServiceProvider

{
Wo
public function register(): void
{
$thisapp—singleton(CommandBus::class, function () {
$commandBus = new CommandBus();
$commandBus—middleware(new LogMiddleware());
return $commandBus;
3);
}
}

Another, more complex middleware is provided by the event sourcing
package: the RetryMiddleware. This one will retry any failed command a
given amount of times before permanently failing it. This is especially
useful if there's a high chance of concurrent requests happening to the
same aggregate root instance.

Imagine that our cart could be altered by multiple people at the same
time. We need to make sure that operations on our cart aggregate root
are performed in sync, otherwise, our chronological event log might
become corrupted. So what happens if two people want to make a
change to this aggregate root at the same time?

---

# Pagina 161

Well, one of the commands will fail because the package guards against
these kinds of race conditions. But now what? You probably want to retry
the failed command because chances are high it’ll succeed, even with the
changes made to the aggregate by the previous command. So we want to
re-retrieve the aggregate root (to have the most up-to-date version) and
dispatch the failed command once more.

This is what the RetryMiddleware does for you behind the scenes. It's a
very simple approach to handling concurrency conflicts, but in many
cases also effective.

TESTING

Just like events, commands themselves shouldn't be tested if they only
contain data. Handlers of course should, and having a command bus
allows some tests to be simplified.

Imagine a complex process that consists of several commands. You
would test each command handler individually, but you’d also want to
know whether all commands are triggered in the right order. With the
command bus, you have one central place where all commands arrive,
and thus a place where you can assert which commands were triggered
and which were not.

---

# Pagina 162

You could, for example, have a testing command bus that not only
dispatches them but also keeps a log of all the commands that passed in
order. You could read that log (it could be an array of command names)
and make assertions based on it.

public function test_complex_process
{

$this—-commandBusdispatch(new StartProcess(/* .. */));

$thisassertEquals(
[
StartProcess::class,
SubCommandA::class,
SubCommandB:: class,
SubCommandC :: class,
EndProcess::class,
Io
$this-+>commandBus+getLog(),
dl;

It is possible that command buses are overkill for your project. If you're
working in a monolithic project, there's little added value to gain. Also,
keep in mind that there's a cost to using commands: there are more
classes and more indirectness. For some projects, this cost is warranted,
but not for all.

---

# Pagina 163

CQRS

We've arrived at the chapter where we're going to discuss this peculiar
term many have probably heard of: CQRS. CQRS stands for command-
query responsibility segregation. It's a term that many think of as very
complex, but we've actually been doing CQRS all along throughout this
book.

Greg Young first came up with the term CQRS and has often said that you
can't do event sourcing without it (https://www.youtube.com/watch?
v=JHGkaShoyNs). More precisely, in fact, he says that you can do CQRS
without event sourcing, but not the other way around.

Let's look at its name for a moment, “command-query responsibility
segregation”. In other words: CQRS is about segregating (or separating)
the responsibilities of commands and queries into two. We've seen that
commands and actions are all about making changes to the system, while
projections and event queries are about presenting data from the system
to users. The “command” part of CQRS refers to the write side of our
application - the code that makes decisions and persists data; while the
“query” part refers to the read side - the code that interprets data and
state in ways that makes it accessible to the user. Here's Fowler’s
definition:

At its heart is the notion that you can use a different model to update
information than the model you use to read information.

---

# Pagina 164

| find that using terms like “reading” and “writing” very much clarify what
the pattern is about: separating code that writes data from code that
reads data. CQRS claims there are benefits for doing so, so let's take a
closer look.

Considering everything we've discussed in this book up until now shows
that Greg is right: you cannot create an event-sourced application without
CQRS; separating writes (storing events) from reads (projections) is one
of the core principles of an event-driven system.

And while there's no choice about using CQRS or not in event-driven
systems, it's good to know the advantages it offers. Let's compare CQRS
to how Laravel models work: a model represents data from a database
and also exposes a rich query builder API. Many Laravel developers will
go one step further though and add affordance methods on models to
make them easier to work with: $cart+>checkout(/* .. x/) or $cart-
>addItem(/* .. */). While such an approach might work in small projects,
it could quickly get out of hand. Model classes could:

e grow to hundreds of lines of code;

e combine both read and write operations;

e lead to complex relations and side effects between them, and

e result in performance issues because of nested relations, and more.

| began to appreciate the power of CQRS when | understood that there
shouldn't be a one-to-one mapping between the write model and the
read model. On the write side, we have events that originate from one
aggregate root, for example the events related to the cart; but we can
have several different projections of those cart events, as well as
projections spanning several different aggregates.

---

# Pagina 165

We already know about one projection: a table that keeps track of the
cart and its items so that customers can see their cart via a web
interface. But what if we also need an admin panel showing reports about
how many carts were checked out per day, together with their total
value? Should we aggregate all existing carts at runtime into a data set?
No: we can make a new CartAdminReport projection or use an event
query and replay all previous events on it.

What if you needed a very performant search index on all your products?
An integration with, for example, Algolia or ElasticSearch could be
another projection, especially for that goal. Such a projection doesn't live
in your database, but still, it's one interpretation of the event stream and
one read-model amongst many.

The best part is that everything that you want to add to the read side can
be done without any breaking changes: the events that are the source of

truth of our application have been stored all along. We're only making new
interpretations of those events after the fact.

Another question that developers often struggle with is whether the write
side is allowed to use data from the read side to make decisions on. For
example: can the cart aggregate root use a projection to determine
whether an operation is allowed or not?

As we've seen, the power of aggregate roots lies in that its internal state
is reconstituted from events at runtime. But there can be cases where it
feels like you're just copying the same data structure you already had as a
read-model in order to build an aggregate root's internal state.

---

# Pagina 166

Some people claim that using read-models in the write side is never
allowed. I'd say the answer is a little more nuanced, though. For example:
if your projections are always a synchronous operation after events are
dispatched, you know for sure that read-models can’t contain outdated
information. Synchronous projections aren’t always possible though, but
even then, there might be cases where it’s better to deal with some
inconsistency issues instead of trying to keep track of all state internally
in the write side.

Greg Young says the same, by the way: there are cases where querying
the read side from the write side is simply much easier; it doesn’t make
sense to get hung up on it if you know what you're doing.

It's questions like these that scare developers from using CQRS and event
sourcing. They fear the big list of rules that comes with the pattern, a list
that originated in large projects for specific use cases. Mind you: this list
of rules is very useful in many cases, but you should carefully determine
which should be used where and not just blindly follow them. Ross Tuck
has written a great post on common misconceptions about commands
and command buses on rosstuck.com, in his conclusion, he says:

But remember, the point isn’t to cargo-cult [...], it’s to understand the
constraints and decisions that lead to [a] tactical choice.

| hope you're as excited as | am at this point: everything we've discussed
about event sourcing has led us to discover that we’ve been doing CQRS
all along and that it’s an incredibly powerful and flexible way to structure
our code.

---

# Pagina 167

Of course, as with everything, CQRS isn't the solution to all problems.
We've established this idea in the very beginning of this book as well:
event sourcing isn't for all projects. But when you're dealing with a project
that's large enough, with enough complex process flows, it's a life
changer to be able to have these kinds of patterns to help guide you.

---

# Pagina 168

CHAPTER 15

SAGAS

Back in chapter 9, we discussed the concept of reactors to manage the

program flow. | mentioned that reactors can be used to create so-called

sagas or complex process flows. This chapter will be dedicated to such

flows.

Let's start by looking at the order part of our event diagram. You can see

everything related to an order is triggered automatically via reactors.

15. Sagas

CartToOrder
Reactor Create
Order

OrderPayment

PaidReactor Complete

Order

Cancel
OrderPayment Order
FailedReactor

167

---

# Pagina 169

Yet, there's still something missing in this diagram: what should happen
when an order completes? We should actually do two things: generate an
invoice PDF and send it via mail to the customer.

Since we can't send a mail before the PDF is generated, this process
should be treated as “a whole”. That poses an interesting question
though: what if PDF generation is done asynchronously? Maybe there's
even a dedicated service, independent of our main program. While
“generating a PDF” and “sending a mail” is a single process, it turns out
that this process itself is divided into several smaller pieces.

This is the kind of problem a saga aims to solve.

---

# Pagina 170

We'll start by adding an OrderCompletedReactor, this is the reactor that
will oversee the process as a whole.

\
\
\
N

15. Sagas

169

---

# Pagina 171

What this reactor should do is issue two commands: first create a PDF,
next send the mail. In our diagram, it would look something like this:

OrderInvoice

CreateOrder Coeated

Invoice

OrderCompleted |
Reactor

Mail OrderMail

Sent
LI

Maybe you can already see where we're going with this: our reactor will
listen, not only to the OrderCompleted event, but also to the

| SendOrder

OrderInvoiceCreated and OrderMailSent events: from the outside, these
events represent one process, so it's OK to handle them in the same
reactor.

---

# Pagina 172

Our reactor would look something like this:

class OrderCompletedReactor extends Reactor

{
public function onOrderCompleted(
OrderCompleted $event
): void {
$order = Order:: find($event—orderUuid);
(new Create0rderInvoice)($order);
}
public function onInvoiceCreated(
OrderInvoiceCreated $event
): void {
$order = Order:: find($event—orderUuid);
(new SendOrderMail)($order, $event—invoicePath);
}
public function onMailSent(
OrderMailSent $event
): void {
Log::info("Mail for order {$event—number} was sent.");
}
}

As you can see, the basic idea of sagas isn't new. We're just structuring
code a little differently. By doing so, we're getting a few advantages.

First, sagas can manage their internal state, just like aggregate roots. You
could listen for events, store some of their data as class variables and
make decisions based on that state later in the process.

---

# Pagina 173

Second, you could introduce a way of serializing sagas and persisting
them to disk. Imagine a process that could take days to complete and
that sometimes needs a decision to be made to move along. You could
attach a unique identifier to a saga and persist it so that you can retrieve
it at a later point in time.

Finally, sagas could handle rollback functionality if something goes wrong
somewhere in the process. If those errors are represented as events, you
could hook into them and, for example, issue some commands to reset
the database state back to where it was before the process started or
maybe notify the right person about the failure.

Remember that there are ways to solve our initial example without using
sagas: we could have a single reactor method that listens for the
OrderCompleted event, and that will generate a PDF and send a mail in
sequence. This solution is definitely enough if you're working in a
centralized codebase.

Sagas do have their place in complex applications, especially if you're
working in a distributed system where there's no other way but the
handle events asynchronously. They are a good solution for a specific set
of problems.

---

# Pagina 174

CHALLENGES
WITH EVENT
SOURCING

We've covered the basics and how to use
them in practice. Up till now, we've mainly
focused on the good parts of event
sourcing. We need to be realistic though:
event sourcing comes with a set of
challenges that don't exist in normal CRUD
applications. We get lots of value in return,
don't get me wrong, but we need to
rationally address those challenges and
find ways of dealing with them.

This part of the book is a collection of
standalone topics that you can refer to
whenever you're dealing with a specific
problem. The beauty is that almost all
problems with event sourcing are already
solved. You just need to know the right
solutions for them.

---

# Pagina 175

EVENT VERSIONING

One of the only certainties in software development is that most things
will change, and almost nothing is permanent. The same goes for an
event-sourced system. We've discovered that making changes to the
read side of our application is trivial; it's even one of the large benefits of
event-sourced systems. Making changes to the write side is another
story though.

| want to clarify something upfront: the problem of dealing with change in
an event-sourced system is already solved. In fact, there are many
solutions to deal with change and versioning, and it’s only a matter of
picking the right one for the right circumstances. It is true that dealing
with changes in an event sourced system is different compared to a
CRUD application. Different doesn’t mean better or worse though, and it’s
important to keep that in mind.

Some techniques in this chapter might seem counterintuitive if you're
coming at the problem from a CRUD perspective, but remember what we
gain from using event sourcing. Depending on the kind of project, event
sourcing delivers much more than it costs.

First, we'll set the scene to discover what kind of problems we might run
into.

---

# Pagina 176

Imagine your application has been in production for two years, and
suddenly a major change to the shopping cart is required. Now, consider
for example, that the new GDPR guidelines just came into effect, and all
customers that don’t have an account — in other words: guests who
checked out a cart — must give explicit permission that their data may be
used according to the privacy guidelines listed on the website.

In other words, we need to add an $agreedWithPrivacyPolicy property
on our CartChecked0ut event:

class CartCheckedOut extends ShouldBeStored

{
public function _ construct(
public string $cartUuid,
public Carbon $date,
public CustomerData $customerData,
public bool $agreedWithPrivacyPolicy,
) {
}
}

So we make the changes to our event, update the projectors and reactors
to understand those changes accordingly, but find our code will break.

The issue lies with all previously stored events: older serialized versions
of the CartCheckedOut class miss this $agreedWithPrivacyPolicy
property. Trying to unserialize older events (which happens when
reconstituting an aggregate root, for example) will fail because some data
is missing.

Approaching this problem with a CRUD mindset, we know that we can
use migrations as a solution. We could change the stored events in the
database using a script when deploying our code to production, and we're
on our way again.

---

# Pagina 177

But remember how we've always said that events are the only source of
truth. If we're going to change that truth for past events, there will be a
number of problems.

First, we can't trust our event log to be immutable anymore. Immutability
is a beautiful thing in event sourcing. The fact that events are immutable
and never changed is the cornerstone principle that allows us to make a
number of assumptions throughout our codebase. The fact that we can
throw away all our application state and trust it to be rebuilt from events
to the same result, is one such guarantee. Another one is that we can
incrementally add projections and know that they will be based on exactly
the same data as previous projections.

The second problem with changing stored events isn't obvious in smaller
projects but is a painful reality in distributed systems (we'll cover this
topic in depth soon). There could be numerous consumers listening for
the same event on different servers, and we don’t have direct control over
all of them. We can't just change previously recorded events and expect
all of those consumers to know about that change, let alone expect them
to handle that change correctly.

Finally, adding a single property is a relatively small change, but can you
imagine what kind of work would need to be done if it was more complex
than that? What would happen with properties being renamed or property
data stored in another format?

The bottom line is: the $agreedWithPrivacyPolicy property didn’t exist
before deploying this new feature, and we shouldn't fight that idea. The
old events will stay exactly as they were when originally dispatched.

Our original events still can’t be reconstituted, so how do we solve the
problem then?

---

# Pagina 178

We'll start with the simplest approach to deal with these kinds of
changes: versioning events. If we assign a version to our event classes,
and bump that version once we made changes to an event, we can use
that version number to transform old events to new ones on the fly. This
practice of transforming is also called upcasting: we're creating newer
versions of our old events in memory.

In practice this means that our CartCheckedout event would look like this
after adding $agreedWithPrivacyPolicy:

use Spatie\EventSourcing\Attributes\EventSerializer;
use Spatie\EventSourcing\Attributes\EventVersion;

al

EventVersion(2),

EventSerializer (CartCheckedOutSerializer ::class),
]
class CartCheckedOut extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public Carbon $date,
public CustomerData $customerData,
public bool $agreedWithPrivacyPolicy,
) {
}
}

By default, all events are stored with version number 1; you can override
that value by using the EventVersion attribute. If we change the version
to 2, all CartCheckedOut events dispatched after this changed will be
marked as version 2.

---

# Pagina 179

Marking an event with another version isn't enough though. The second
piece of the puzzle is to provide a custom serializer for this event, one
that knows how to deal with different versions. We can use the
EventSerializer attribute to configure it.

Such a serializer would look like this:

use Spatie\EventSourcing\EventSerializers\JsonEventSerializer;

class CartCheckedOutSerializer extends JsonEventSerializer
{
public function deserialize(
string $eventClass,
string $json,
int $version,
string $metadata = null
): CartCheckedOut {
$data = json_decode($json, true);

if ($version = 1) {
$datal'agreedWithPrivacyPolicy'] = false;

return new CartCheckedOut(... $data);

When deserializing an event - meaning converting it from JSON to an
actual class - we check the version that was stored with it. If in our case,
it’s version 1, we know it's an old payload and should manually provide a
conversion.

---

# Pagina 180

Upcasting can feel like we're supporting legacy code indefinitely and that
we have to write code to deal with that explicitly. Remember though, the
benefits we get from ensuring our events are the only source of truth:
they outweigh the maintenance cost associated with versioning.

A variation on upcasting is what Greg Young calls event negotiation. The
idea is that stored events can be represented as several versions,
depending on who's consuming them. This pattern becomes especially
useful when you're dealing with distributed systems and when there are
several event consumers that you don't directly control.

In practice it means that the CartCheckedout would be able to be
retrieved as version 1 and version 2. Imagine there's another service
listening to the events your system is emitting (the details of how those
events are emitted don't matter for now, you can assume there's some
kind of HTTP layer between those two services.) Now imagine we, the
producers of events, want our system to move forward, but don't want to
wait until all consumers have caught up.

We could provide a mechanism for consumers to specify which version of
events they are compatible with, and provide them the payload in the
correct format. This approach means that you'd need to be able to
convert events between all possible versions you're going to support. It's
definitely not an easy task.

You can feel we're venturing into the microservices world. You already
know that we won't cover microservices in detail, but we'll spend a
dedicated chapter on the general ideas. We'll leave event negotiation here
for what it is, but if you want to learn more about it, l'd recommend
reading Greg Young's book called “Versioning in an Event Sourced
System”.

---

# Pagina 181

There are some cases where you really need a way of converting old
events to new ones. If you can guarantee that all consumers of those
events are properly updated as well (projectors, reactors, event queries,
aggregate roots, etc.), you can consider this approach.

The advantage of migrated events is that you don't have to deal with
legacy code like with upcasting, but the downside is that you'll need a
way of migrating your events. Such migrations shouldn't be done with
SQL queries. After all, you not only need to update your events, but also
replay all related projectors, which can take a lot of time — hours, maybe
even days.

We'll need a way to automate our migration process and keep our original
application running while it's rebuilding its state with the new changes.
You can feel where we're going with this: migrating will be a multi-step
process.

First, we'll need to migrate the events themselves. I’ve already mentioned
the concept of event streams early in this book, and it's this mechanism
that we can use to our advantage. You can think of an event stream as a
collection of events that belong together. A common example are the
events related to an aggregate root: they form a stream based on the
aggregate’s UUID. We can use those streams to copy events from old
streams to new streams, transforming them along the way to their new
format. When all the work is done, we can remove the old stream and use
the new one. This technique is aptly named copy-replace.

Since a stream always represents a collection of events that belong
together, we should be able to remove a stream as a whole safely. For
example, you shouldn't be allowed to remove a CartItemAdded event from
a stream. That would result in an incorrect cart at the end, but you could
remove the stream as a whole, essentially acting as if the cart never
existed.

---

# Pagina 182

We start by marking old events as belonging to a stream called “v1”. If you
know at the start of your application that these kinds of migrations will
certainly happen in the future, it might be a good idea to tag all events
from the start. A stream tag is nothing more than a meta property on
every event, it's a category we can filter on.

Next, everything needs to be in place for our projectors to handle the new
type of events. If high availability is crucial in your system, or if you know
rebuilding will take more than a couple of minutes, you could provide a
separate version of projectors to deal with the new events and keep the
old ones for now as well.

When everything is in place, we can deploy our changes and nothing
actually alters. Production events are still tagged on the v1 stream for
now, and our old projectors still work as before.

Now it's time for the actual migration. As long as new events are coming
in the v1 stream, we'll keep running our migration script. This script will
take all events from the v1 stream, transform them to new events, and
dispatch them again on a new stream called v2. We must ensure that only
our newly added projectors handle events from this stream, and not the
existing reactors or projectors.

When our script has handled all events, we'll finally make the switch so
that new events are now dispatched on the v2 stream, and make sure
that all reactors and projectors now work with the v2 stream instead of
the old one.

In the end, we can delete the old events since they have been moved and
replayed, all while the old system was still running.

This is by no means an easy task to do and in fact, Greg Young even calls
it “the nuclear option of versioning”. It's a powerful pattern, but you need
a very good reason to even consider it. Also, note that the event-sourcing
package we're using doesn’t block you from doing this, but it also doesn't
provide a framework to help you with it. If you’re doing these kinds of

---

# Pagina 183

migrations, you'll have to write a migration script tailored to your needs.

With all of that being said, the most important thing to keep in mind is
that it’s better to prevent than to cure when it comes to event versioning.

Sometimes it’s better to create new events and new projectors instead of
trying to version or migrate events to new streams. If there are too many
changes between the old and new version of a specific event, it could be
an indicator that you're better off leaving the old events and their
handlers and start with a clean(er) slate.

Also, try to keep events small. It’s better to have several specific events
like ProductNameChanged and ProductedInventoryAdded instead of
ProductUpdated. The more ground covered by an event, the more likely
you'll have to deal with complex versioning problems in the future.

Finally, keep relevant data on events, even when it seems like that data

will never change. For example, shipping costs might always have a 6%
tax rate, but it’s still valuable to store that data with the event. Imagine if
that rule changed somewhere in the future and you were doing all tax
calculations in projectors themselves; you wouldn't be able to correctly
rebuild your state if the old tax rate should be applied to old orders and
the new rate to new ones.

---

# Pagina 184

A common pitfall you need to watch out for in those cases is that
projectors start to have time-specific conditions:

class CartProjector

{
public function onCheckedOut(CartCheckedOut $event): void
{
$shippingVatPercentage = $event—created_at > '2020-01-01'
? 0.12
: 0.06;
$totalShippingCost = $event>shippingCost
* $shippingVatPercentage;
Ul
}
}

You're going down a very deep rabbit hole if you start to do time-
sensitive projections. It would have been much easier to have avoided
this versioning problem altogether and store the VAT percentage with the
event:

class CartProjector
{
public function onCheckedOut(CartCheckedOut $event): void
{
$totalShippingCost = $event—shippingCost
* $eventshippingVatPercentage;

IT

---

# Pagina 185

Chances are you won't be able to avoid event versioning completely.
Keep calm and know about the tools available to tackle the problem. Like |
said at the start of this chapter: the problem of event versioning is
already solved. You just need to identify the right solution for your
specific situation.

---

# Pagina 186

SNAPSHOTTING

A problem you should rarely deal with (though worth discussing) is event
snapshotting. In some cases, aggregate roots become performance
bottlenecks because of the number of events they have to load in
memory. If the event stream associated with an aggregate root becomes
too large, your code might be slowed down by it.

| want to make clear upfront that snapshotting should be your last resort
when it comes to solving performance problems; there are other ways to
deal with these issues without relying on snapshots. In fact, those
solutions are probably always preferable, so let's cover them first.

To start, we should determine what “an excessive number of events” is
within the context of a single aggregate root. A few hundred events is
fine; if we're speaking of thousands, we should start to worry.

Next, we should design our aggregates in a way that they won't
accumulate an infinite amount of events over time. We should design
them so that they represent a finite process. A cart is the perfect
example: it's a process with a clear start and end; after it's checked out, it
won't grow any further.

---

# Pagina 187

Moreover, it’s reasonable to assume that a cart will never accumulate
more than a few hundred events during its life cycle, so we're safe to say
our cart won't give us any performance problems. If, on the other hand,
we're modelling a log of all carts as an aggregate root, things might get
ugly. Above all, this should be a warning sign to reconsider the
architecture of that part of your application. Also, keep in mind that
aggregate partials are still part of the aggregate and that splitting such
complex aggregate roots would face the same performance issues.

Finally, we should be wary not to do any expensive operations when
applying events and reconstituting the aggregate root. Bottlenecks could
go from expensive mathematical operations to handling I/O — which
should definitely be avoided at all costs in aggregate roots! Aim to move
those parts outside the aggregate root and only keep simple data in it.

If all else fails, there's still the option of snapshotting. The idea isn't
difficult: take a snapshot of an aggregate root's state and store it in the
database. The next time an aggregate root is retrieved, it’ll start from that
snapshot and only apply events that happened after the snapshot was
taken.

Snapshotting, and thus serializing an aggregate root, comes with the
same challenges as serializing an event (or any kind of class): you can’t
make changes to your current implementation without taking all
previously-stored versions into account. This results in problems like
aggregate root versioning, which can become complex over time. While
previously only our events were the source of truth, we now also need to
carefully think about making changes to our aggregate roots.

---

# Pagina 188

In all fairness, aggregate roots are a little less complex compared to
events when it comes to versioning: you could always throw away an old
snapshot, reconstitute the aggregate root from scratch and create a new
snapshot. This means you'd need a dedicated rebuild step during
deployments for snapshotted aggregate roots, which in turn adds a new
layer of complexity.

All that to say that snapshotting is rarely the solution to performance
problems. Still, for completeness sake, it's worth mentioning that it is an
option.

So with all those caveats and disclaimers, let's look at how to use
snapshots in practice. Taking a snapshot of an aggregate root is as easy
as calling one method on it:

$cartAggregateRoot = CartAggregateRoot::retrieve($cartUuid);

$cartAggregateRoot—snapshot();

When and where you're taking snapshots is up to you. You can make daily
snapshots of all aggregate roots as a cron job, or you could set up very
specific triggers for individual aggregate roots. Your strategy should be
guided by the project's needs.

---

# Pagina 189

There are two methods you can implement on your aggregate root to deal
with the versioning issue: getState() and useState():

class CartAggregateRoot extends AggregateRoot

{
protected function getState(): array
{
$class = new ReflectionClass($this);
return collect($class-getProperties())
—mapWithKeys(fn (ReflectionProperty $property) > [
$property—getName() > $this{$propertygetName()},
1)
>toArray();
}
protected function useState(array $state): void
{
foreach ($state as $key > $value) {
$this {$key} = $value;
}
}
}

By implementing these methods, you can make changes to the payload
when serializing and deserializing aggregate roots, just like we're used to
when versioning events.

To summarize: snapshots themselves aren't difficult to use, but rarely are
they the best solution for performance problems. It's good to know they
are available and how they work, but you'll rarely need them.

---

# Pagina 190

MICROSERVICES

Throughout this book, we've approach event sourcing mainly from a
single application's point of view. This is because the majestic monolith
approach is still the most popular within the PHP and Laravel community,
but also because microservices and distributed systems come with a
whole set of problems that are beyond the scope of this book.

Thanks to its indirect and decoupled characteristics though, event
sourcing is an excellent way of modelling microservices. Skipping the
topic altogether would mean missing out on experiencing the strength of
event sourcing within a distributed system, so we will spend one chapter
discussing some high-level ideas.

What makes event sourcing and microservices such a good match is that
both focus on being decoupled and scalable. A microservice architecture
consists of several standalone services, each living in their isolated
bubble, communicating with each other via messages . HTTP is a common
way of doing so). These services are small applications with their own
database, their own code (often using different languages between
them), and their own internal state.

Replace “HTTP messages” with “events”, and you start to see how both
paradigms perfectly fit together. Microservices often have a central
message bus that they use to send messages to, and receive
notifications from, each other. Exactly how we described our event bus.

---

# Pagina 191

Since communication between services happens over the wire (using
HTTP or any other kind of protocol), we'll need ways to serialize
messages, just like we need to serialize events to store them.

As well as that, event sourcing not only offers a way of indirect
communication, but it also provides a whole set of patterns for dealing
with managing state based on such communication.

You can see why the two are such a great match.

It's not all fun and games: microservices add a lot of challenges for
programmers and devops to deal with. In fact, many well-known software
architects like Eric Evans and Greg Young warn and talk about the
complexity of microservices.

Let's take one example to illustrate the kind of complexity you have to
deal with.

We'll use the product inventory system we've been using in the examples,
and we'll imagine we're Amazon for a moment. It’s impossible to have one
central place serving all Amazon's global traffic to manage inventory, so
we need to scale horizontally across the globe.

What happens when a user adds an item to a cart or checks it out, and
the product inventory must be updated? The inventory service closest by
will handle that request, but it also needs to be kept in sync with other
services. Remember: each node has its own database to ensure there's
no bottleneck. Now imagine another customer adding the same item at
exactly the same point in time but on another node. In reality, the item
was already sold and out of stock because of the purchase on node A,
but node B wasn't aware of those changes yet.

---

# Pagina 192

How will you deal with such conflicts? This problem is called the problem
of eventual consistency: if we decide to scale our system horizontally to
improve availability, it means we're paying the price with consistency.
Making sure everything is consistent at all times would mean introducing
a central service managing the only source of truth, and thus creating a
new bottleneck.

You either choose between availability or consistency - you can't have
both.

Greg Young describes a great way of dealing with this problem: he says
to embrace it and deal with the consequences instead of fighting it.

Let's look at the real world for a moment. Imagine there are two physical
shops using a shared warehouse, and two customers order the same
product at exactly the same time. How would such a problem be
resolved? Once the problem is detected by either store manager A or
store manager B, one customer's order is cancelled or delayed after the
fact.

Greg Young says that the key in dealing with eventual consistency isn't to
prevent it, but to be able to detect it in time, and to deal with it when it
occurs, just like we'd do in real life.

With event sourcing, we have a solution at hand: detect after the fact
whether two conflicting events occurred, and have a separate flow in
place for when that happens. If a conflict happens once a month, it's
probably not worth building an automated flow to handle it. If, on the
other hand, it happens 50 times every second, it's crucial to handle it
automatically. The great part is, event sourcing gives us all the building
blocks we need to be able to detect such conflicts, and to handle them
accordingly.

---

# Pagina 193

Let's continue with our example. There are two inventory nodes, each
with their own copy of the product inventory. When an ItemAdded event
comes into node A, it will be stored, and the customer will be told
everything is OK. At the same time, an ItemAdded event for the other
customer with the same product arrives at node B, which doesn't know
yet about the changes that happened in node A.

AddItem a _ 7.

AddItem S__ 2

---

# Pagina 194

Now, each recorded event is given a sequence number: 1, 2, 3, 4, ...
Whenever an event is recorded by a node, this sequence number
increases by one.

INI

ANI

18. Microservices

193

---

# Pagina 195

Both nodes sync events and their sequence numbers between each
other, but not exactly at the time the customer adds their item. Adding
items should be a quick action, syncing events can be handled as a
background task. When these two nodes sync their events though, they'll
notice a conflict in sequencing: there were two events, on separate
nodes, that didn't know about the full state of the other node when they
were recorded. This means there's a potential problem.

18. Microservices 194

---

# Pagina 196

If there's enough stock available to handle both events, then nothing
happens. The events are synced between the nodes and all is fine. If,
however, there is a mismatch that results in a negative amount of stock,
we probably should do something. We dispatch a new event to indicate
that a conflict happened, and have a separate handler for it. This event
could be called InsufficientInventoryAvailable, for example.

ItemAdded #1 |

/ Insufficient
7 / Inventory
se Available

ItemAdded #1

There would be a reactor listening for this event, and it would know how
to handle such a conflict. Maybe one user should receive a cancellation
mail, and maybe one order should be postponed; it all depends on what
the business expects.

You can imagine the complexity of dealing with these kinds of problems
in real-life applications. Luckily event sourcing is a great tool to help
support you in handling them. If you're interested in reading more about
microservices, | can recommend Matthias Noback's book called
“Microservices for Everyone”. We'll leave it at this though, since other
microservice topics are outside the scope of this book.

---

# Pagina 197

PARTIAL EVENT SOURCING

Throughout this book, we've always made the assumption that our whole
system is event-sourced, and we've never considered otherwise because
this book is about event sourcing, after all. Nevertheless, it's an important
issue to address: is event sourcing your whole project a good idea? What
are the alternatives?

Let's revisit our event flow diagram and add a few more sticky notes to
name our aggregates:

I
InventoryFor Product
Inver tony RemovedCartItem RemoveProduct Inventory
| Reactor Inventory Removed
InventoryFor Product
AddedCartItem Inventory
Reactor AddProduct Added

Inventory |

---

# Pagina 198

OrderFor
CartFailed
Reactor

19. Partial Event Sourcing 197

---

# Pagina 199

CartToOrder
Reactor CreateOrder

OrderPayment
PaidReactor Complete0rder

CreateOrder
Pdf

OrderCompleted
Reactor

SendOrder
Mail

FailedReactor
Cancel

Order

“aa |

19. Partial Event Sourcing 198

---

# Pagina 200

PaymentFor
OrderReactor

Create
Payment

Pay
Payment

Fail
Payment

Note that | removed the arrows between events and reactors for now
because they add more noise and aren't important in this chapter.

Have you considered what's missing from this diagram? There's at least
one important thing | can think about: a Product aggregate. Should that
aggregate use event sourcing as well?

The answer to that question will depend on the scope of your project and
its requirements. | was working on a project once where the client didn't
need all the benefits event sourcing gave when it came to products.
Knowing there's a significant overhead to event sourcing when it's not
actually necessary, we carefully considered alternatives.

Ideally, we'd want only part of our system to be event-sourced, and the
other part to be a simple CRUD.

19. Partial Event Sourcing 199

---

# Pagina 201

That poses an issue:

If products weren't event-sourced, but the inventory management and
the shopping cart are, what would replays of our system look like? What
happens if we throw away all cart-related projections and want to rebuild
them, but there's a cart item referring to an old product that has since
been deleted? How would we refer back to data that doesn’t exist
anymore in the CRUD part of our application?

The solution is actually right before us; it's the one rule we've been
repeating over and over again: events are the only source of truth.

If we want to use data from a non-event sourced part of our application,
we can't trust that data to exist forever. So we copy data from our CRUD
system to our event-sourced system using events. At first hand, this
might seem like a lot of data duplication: the CartItemAdded event now
not only contains a reference to the product, but also its name, price,
description and everything that might be relevant if a product were to be
removed in the future. Let's consider what we get in return though:

e we can use event sourcing only in parts of our application where it
makes sense;

e other parts where CRUD is sufficient don't need any overhead that
comes with event sourcing;

e both can be combined in a way that ensures our code will keep
working, even when we rebuild the event-sourced part.

---

# Pagina 202

Take a look at this diagram:

Inventory

Product
Cart

Payment
Order

Maybe you've already noticed the parallels, but we've essentially applied
a microservice mindset to what's actually a monolithic system. We can
see a clear boundary between the CRUD and event-sourced part, and the
only way of communication between them is by using events.

Thinking with a microservice mindset (even in a monolithic project) will be
an advantage in larger projects. Greg Young warns about the dangers of
trying to event source everything within a project: there's a significant
overhead that doesn't always offer enough benefits, and you need to be
careful about the added cost of using event sourcing. Projects that apply
event sourcing everywhere without giving it a second thought often fail
because of the unnecessary complexity. Greg says event sourcing isn't a
framework but rather a pattern you should apply only in those parts of
your system where it makes sense.

Sure, that means there's some additional overhead to managing the
communication between event-sourced and CRUD parts, but it's a price
worth paying to keep your system sustainable in the long run.

---

# Pagina 203

DEPLOYMENT STRATEGIES

A part of event sourcing that might seem daunting at first is dealing with
actually deploying code to production. We've already touched this topic a
little bit when discussing event versioning, but there are some more
things to be said.

First of all, event sourcing doesn't make everything more difficult when it
comes to deploying changes to production. In fact, some parts become
significantly easier.

Consider the write model for a moment. Everything that happens before
events are actually stored: commands or actions, aggregate roots and
their state management or reactors. All code in this layer (most likely
representing the better part of our business logic) can be changed and
deployed without any significant problems. So long as we're able to
interpret the original events, we can change logic about inner state
management in the aggregate root or rewire commands whatever way we
want.

On the other hand, making changes to events or projections do require
careful thought about a migration process.

---

# Pagina 204

Event sourcing makes it easier to reason about migrations because
there's such a clean boundary, and were always guaranteed that events
are the only source of truth. Compare that to the CRUD approach and
imagine there's an important change to the state flow. Chances are we'll
need to write actual database migrations because state is (in part)
determined by data stored in a CRUD model's table.

Still, there's no denying: when it comes to events or projections,
migrations can be quite a bit more difficult compared to CRUD. Consider a
system that's been running in production for several years, with millions of
events, and some projections have to be rebuilt from scratch. Such a
migration could potentially take hours, sometimes even days to finish.

Those cases require a more elaborate approach than simply putting your
application offline as long as migrations are running.

We've already discussed one robust solution before: using a copy-replace
strategy to rewrite events into a new stream with new projectors, while
keeping the application running. Another approach could be to spin up a
copy of the whole application, do all the migrations on that one, and send
new events to both “nodes” while the migration is in progress. You can
see why a microservice architecture might be useful here. If your
application is already built to be horizontally scalable, there's little to no
overhead in using such an approach.

Before considering those complex solutions though, maybe it’s already
good enough to carefully craft a migration path. If you know that a
projector's only interested in a specific set of events, you could filter them
before replaying. If the change only applies to events created in the last
year, you could throw away all projections for that period and replay only
the events within that year. By carefully thinking about what data to
migrate, you can significantly reduce the migration cost and time.

---

# Pagina 205

Frank de Jonge maintains EventSauce, a framework-agnostic event
sourcing library. He shares some interesting thoughts about rebuilding
projections on eventsauce.io:

Rebuilding projections is one of the more complicated subjects in event
sourcing. EventSauce takes an uncommon approach to tackle this
problem: it does not tackle the problem.

Generic rebuild tooling is very complex and imposes some additional
constraints. Even then, generic tooling will probably cover about 80% of
the use-cases.

Frank is giving the most valuable piece of advice when it comes to
dealing with change in event-sourced systems: don't look for a generic
solution because there isn't one. You'll save more time by carefully laying
out a migration path that fits your needs instead of being pushed into a
corner by a framework.

---

# Pagina 206

In practice, this could be as simple a script like this one. In it, we first
clean the projection tables, next retrieve the relevant events, and then
replay them on the projectors:

---

# Pagina 207

class CartReplay
{
public function __invoke(): void
{
DB::table((new CartItem())—getTable())—delete();
DB::table((new Cart())>getTable())+delete();

StoredEvent :: query()
whereIn('event', [
CartInitialized::class,
CartItemAdded::class,
CartItemRemoved::class,
CartCheckedOut::class,
CartFailed::class,
CartPaid::class,
ShippingCostsAdded::class,
ShippingCostsRemoved:: class,
CouponUsed:: class,
CouponRemoved::class,
1)
>orderBy('created_at')
—chunk(1000, function (Collection $data): void {
foreach ([
app(CartItemProjector:: class),
app(CartProjector::class),
] as $projector) {
$data->each(
fn (StoredEvent $storedEvent) >
$projector->apply($storedEvent)

});

20. Deployment Strategies

---

# Pagina 208

| find that such custom migration scripts aren't difficult to write and offer
you much more flexibility to do exactly what you want to, without any
overhead.

When it comes to deployment strategies with distributed systems, | once
again would recommend Matthias Noback's book “Microservices for
Everyone”. Taking a deep dive into this topic would be out of the scope of
this book, but Matthias has lots of good things to say about
microservices in general and uses them with an event-sourced
architecture.

My recommendation is to be wary not to over-engineer your deployment
process, as the easiest solution is, in many cases, the best.

---

# Pagina 209

NOTES ON EVENT STORMING

One of the key building blocks in learning about event sourcing and
building event-sourced systems was our event flow diagram. It
purposefully grew throughout this book. My goal was to mimic some of
the characteristics of real-world event storming: incremental discovery
over time.

There are some notes to be made about how we used event storming
though, and | want to spend this chapter sharing them.

We used event storming from a technical point of view: we already knew
what solution we were working towards and what kind of architecture and
patterns we'd use.

The original goal of event storming is to not think about technical
implementations, but only about the business processes. Ideally, you'd
gather with all stakeholders in a room and spend a day or several
mapping out everything that's relevant to the business and its
stakeholders.

It wasn't the intention of Alberto Brandolini, the inventor of event
storming, to have so many similarities between his diagrams and event-
sourced systems; that just happened to be a side effect of “thinking with
events”.

---

# Pagina 210

If you're doing a real event storming workshop with a client, it would be
my recommendation to keep this goal in mind: what matters is
discovering how a process works - not how to implement solutions
technically.

Throughout this book, we've used event storming in another way than
Alberto meant it for. He said though, that there are very few rules to what
he calls “the event storming game”, so I’m confident in having used it in a
way that worked for us.

In fact, l'd say both techniques have their value: mapping business
processes with all stakeholders, as well as using sticky notes to model
system architecture.

Another difference you'll note with the traditional event storming
approach is the fact that our diagrams were much more vertically focused
instead of horizontally. This might seem like a minor detail, but it signifies
an important difference. “Big picture event storming” — the traditional
way Alberto described it — has its focus on time moving forward. Our
event flow diagram focused on detecting systems, boundaries, and
relations between them - hence the difference.

---

# Pagina 211

For example, here's a diagram of what the flow of cart to order could look
like with big picture event storming:

21. Notes on Event Storming 210

---

# Pagina 212

Remove
CartItem

Checkout
Cart

CartToOrder
Reactor

CreateOrder

You can see it’s much more linear and also repeats sticky notes like Cart
or Order.

| figured it was important to make this side note at the end of the book. |

didn't want this book to be “the definitive guide on event storming”, so it's
best to mention all caveats.

21. Notes on Event Storming 211

---

# Pagina 213

| would recommend looking into the original way of big picture event
storming, because there's much to learn from, even as a software
developer. I'll stick with a combination of both techniques: one for high
level discovering and one for low-level architecture.

---

# Pagina 214

DETAILS WORTH MENTIONING

There have been some small details throughout this book that might have
made you think and wonder why they are done a specific way. They
probably don't need a chapter on their own, so | want to address some of
them in this chapter to make sure there are no loose ends.

UUIDs: objects or strings

In my examples, | always used strings to represent UUIDs. It's a common
practice in the DDD community to actually model IDs with objects. By
doing so, you can leverage the type checker and static analysis tools and
prevent bugs. For example, a UUID belonging to a cart could be
represented with a CartUuid instead of a string. On top of that, an object
has more flexibility compared to a scalar type.

We're actually using UUID objects in our projects, but since | didn't find
them to add value in the standalone examples in this book, | opted for
strings.

Naming Aggregate Roots

You probably noticed that | always suffixed aggregate root classes
throughout this book: CartAggregateRoot, OrderAggregateRoot, etc.

| usually suffix my classes when there's a likely chance of name collisions.
Even though projections and aggregate roots live in separate
namespaces, | find that sharing the same name (e.g. Cart) adds
unnecessary cognitive overhead when programming, even when using an
IDE and auto-imports. This problem is only amplified within the context of
a book.

---

# Pagina 215

| deliberately chose to suffix aggregate roots instead of projections
because of the expectations of the Laravel audience: most Laravel
developers are used to naming their (read) models without suffix, and |
wanted to mirror that.

If you're starting a new event sourcing project though, my advice would
be to suffix projections and not the aggregate root. So Cart would be the
aggregate root, and CartProjection could be a name for the projection.

Aggregate Partials

This was already briefly mentioned in the chapter on aggregate entities —
a.k.a. partials — as well. In order to avoid confusion between the
structural pattern of splitting aggregate roots into several classes and
DDD entities, we’ve decided to rename AggregateEntity to
AggregatePartial in the latest version of our event sourcing package.


<a id="test-v1-95c7ea486b"></a>

## test v1

Fonte `pdf/test-v1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test v1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test v1"
issues: []
discussions: []
status: draft
~~~

</details>

---
# Pagina 1

EVENT SOURCING
IN LARAVEL

A Beyond CRUD strategy

By Brent Roose

EVENT-SOURCING-LARAVEL.COM | sante |

---

# Pagina 2

EVENT SOURCING
IN LARAVEL BY SPATIE

A hands-on course to start using
event sourcing in large apps.

Brent Roose

---

# Pagina 3

Published 2021 by Spatie.

Reviewers: Freek Van der Herten, Matthias Noback, Stephen Moon, Wouter Brouwers
Design & composition: Sebastian De Deyne, Willem Van Bockstal

This book is a distillation of the lessons learned by the Spatie team the past two years:
Adriaan, Alex, Brent, Jef, Freek, Niels, Rias, Ruben, Sebastian, Willem, and Wouter.

Version 12a70f4-1
To report errors, please send a note to info@spatie.be.

Created in Belgium.

---

# Pagina 4

TABLE OF CONTENTS

Preface ....................... 00000 r eee rrerr eee ere re ce ce riore resize nice o seniee 4
Introduction ....................000ccccceeerer ere ee eee ecco size ze zeri ze nenenene 8
Part 1: The Basics ....................c 000000 eee erreee ee zeri ceci ci rie neoeee 17
1. Event Driven Design ...............0 00 18
2. The Event BUS ................0 LL 28
3. EVENTS L....... eee e eee eee cere ee eee n eee eee een neeaee een eneeeaee eee ens 31
4. Modelling the World ..............cccccc cece cee ee eee eeeeeeeeeeeeeeeaeee 37
5. Storing and Projecting Events ........... ccc cece cece eee cee cece cece eee 44
6. Projectors in Depth ................ cece cece cette teen ee eee eee eeeeeeeeeeee 63
7. Event Queries .................. ei 75
8. Reactors ............ i 83
9. Aggregate Roots ..................... 00 95
Part 2: Advanced Patterns ..........................c00000rre e rrerieeeeo 112
10. State Management in Aggregate Roots ........................... 113
11. Aggregate Partials ...................-.-00 0 128
12. State Machines with Aggregate Partials .........................0.... 138
13. The Command BUS .................-L Lee 148
14. O10) SS ii 162
15. Sagas ........... 167
Part 3: Challenges with Event Sourcing ...........................000.. 173
16. Event Versioning ............ cece cece eee e eect eee e teste eee eee eee eee eee 174
17. Snapshotting ..............0 0 185
18. Microservices ................. Le 189
19. Partial Event Sourcing ............0.L eee ee eee eee eee eeeeeeaeeaeeneee 196
20. Deployment Strategies ........ 0... cece cee cee cece cece cece ence eeees 202
21. Notes on Event Storming ...............0 020 208
22. Details Worth Mentioning .............. cece eee eee eee ee eee eee e ee eneees 213

---

# Pagina 5

PREFACE

Do you know the feeling of looking back on your old code and thinking to
yourself, “what was | doing?” | doubt there will ever be a project where |
wouldn't want to change anything after a few years or even start over
again from scratch. Whether that's a productive thing to do is another
matter because often it isn't the wisest choice, but that's OK. Still, | can't
shake the feeling of wishing | knew better “back then”.

I've begun to use those feelings whenever | start a new project. | think
about previous projects and their difficulties, and aim to avoid them now
that | have a clean slate. Looking back on the last three projects I've done
(each taking about two years), | can see how that strategy has worked.
Every new project has been better and more polished, and every new
project has been built on the knowledge of previous ones. | doubt this
learning process will ever stop: when my knowledge and skill grows, I'll be
able to tackle more complex projects, forcing me to improve further.

To me, this “lifecycle of a developer's ability”: the constant learning,
growing and improving, discovering new things, again and again, is what
makes this job worthwhile.

This book describes the next step in my developer's journey and aims to
teach you as well. | consider it the successor to my previous book
“Laravel Beyond CRUD” — you don't need to read it to follow along with
this one, and this book also doesn’t make Laravel Beyond CRUD obsolete.
In the previous book, my colleague Freek stated: “There’s no approach
that is inherently right or wrong”.

---

# Pagina 6

| can wholeheartedly agree with this statement: there's no right or wrong
way. However, some techniques might be better suited for specific
projects, of course, and this book will explore one of those techniques: a
way of designing projects with very complex processes that make them
highly flexible and sustainable. You'll learn new ways of thinking about the
“program flow” and simplify what seems to be extremely complex
processes.

On reading this book

All examples are written in PHP 8, and most of them will be in the context
of a Laravel application. However, you don't need any prior knowledge of
them to follow along; you can apply the same patterns and principles in
any project or framework.

Whether you already have theoretical or practical experience with event
sourcing, or whether you've never even heard of it, you'll be able to learn
from this book. We'll start with the very basics of events and an event-
driven mindset, then we'll introduce the foundations of event sourcing
and the patterns that come with it, and finally, we'll cover in-depth topics.

So if you're already familiar with event sourcing, you could choose to skip
the first part of this book or come back to it after you’ve read the more
complex topics.

TESTING

Whenever you encounter a block like this, it’ll show you how to test
specific components. Specifically, the first part of this book will focus on
all the building blocks needed in event-driven design and event sourcing;
it's those chapters where you'll find these dedicated testing blocks.

---

# Pagina 7

One feature we'll often use when writing tests are test factories. They
look like this:

CartItemAddedFactory::new()
—withProduct(
ProductFactory::new()withPrice(10_00)
)

>create(),

Unlike Laravel’s built-in model factories, we will need a more general
approach to build test objects that aren't models, objects like events, for
example. That's why we'll use these simple factory classes. If you're
interested in how they work, you can check out the source code that
came with the demo application.

Keep in mind that testing is crucial when building event-driven
applications. | know it's sometimes tempting to skip testing and come
back to it later, so I've done my best to keep examples as short as
possible and directly to the point.

Don't skip tests; you'll save yourself a lot of trouble.

Demo app

Bundled with this course comes a demo app: a shopping cart. This
package has grown to fit the needs of this book but could also be a
stepping stone to start your new real-life shopping cart project. We'll
often refer to the demo app throughout this book, so definitely keep it
close by.

---

# Pagina 8

| realise that it is impossible to write a shopping cart that fits everyone's
needs. Based on my own experience, | know that there are often lots of
tiny details and intricacies that come with a client's business, and it
wouldn't make any sense trying to code all of those possibilities in one
package. That's why, if you want to use this code as the starting point for
your new project, you're free to use and change it in whatever way your
project requires.

With all of that being said, it’s time to dive in. | hope you have fun!

---

# Pagina 9

INTRODUCTION

To many developers, event sourcing is a magical beast that's used to
build extremely complex, often distributed projects. And there's good
reason for that: event sourcing is a pattern that forces code to be built in
a way that fits those complex projects exceptionally well.

Words like “modularized”, “distributed”, “scalable” and “versatile”, come to
mind to describe it - characteristics you can't do without if you're building
applications at scale. Think about a popular webshop or a bank, handling
maybe thousands if not millions of transactions per second. Event
sourcing is most often associated with those kinds of projects.

And thus, event sourcing is rarely ever used in smaller projects: the ones
many developers deal with, the ones many of my regular blog readers
work on daily. | think this is because of a fundamental mistake of what we
think event sourcing is.

---

# Pagina 10

When | discuss event sourcing, people often assume that it comes with
significant overhead and that that overhead isn't justified in smaller
projects. They say that there's some pivot point, determined by the scope
of the project, where event sourcing reduces costs, while in smaller
projects, it would introduce a cost overhead.

9
S
È

Event Sourcing
at
N

SS
x
~
> Pivot Point

Cost

Scope

And, of course, this is an oversimplification, but it visualizes the argument

very well; we should only use event sourcing in projects where we're sure
it'll be worth it.

The problem with this statement is that it doesn’t talk about just event
sourcing. It talks about event sourcing with all its associated patterns:
aggregates, sagas, snapshots, serialization, versioning, commands etc.

---

# Pagina 11

This is why I'd say our graph should look something more like this:

x
&

Event Sourcing
+ aggregates
+ sagas
+ snapshots
+ versioning
+

Cost

Scope

But does it even make sense to use event sourcing without the patterns

that build on top it? There’s a good reason why those patterns exist.
Those are the questions | want to answer today.

---

# Pagina 12

Here's Martin Fowler's vision on what event sourcing is:

We can query an application's state to find out the current state of the
world, and this answers many questions. However, there are times when
we don’t just want to see where we are, we also want to know how we
got there.

Event Sourcing ensures that all changes to application state are stored as
a sequence of events. Not just can we query these events, we can also
use the event log to reconstruct past states, and as a foundation to
automatically adjust the state to cope with retroactive changes.

The fundamental idea of Event Sourcing is that of ensuring every change
to the state of an application is captured in an event object, and that
these event objects are themselves stored in the sequence they were
applied for the same lifetime as the application state itself.

In other words: event sourcing is about storing changes instead of their
result. It's those changes that make up the final state of a project.

With event sourcing, the question of “is a cart checked out” should be
answered by looking at the events that happened related to that cart and
not by looking at a cart's status.

---

# Pagina 13

That sounds like overhead indeed, so what are the benefits of such an
approach? Fowler lists three:

e Complete Rebuild: the application’s state can be thrown away and
rebuilt only by looking at events. This gives lots of flexibility when you
know changes to the program flow or data structure will happen in the
future — l’Il give an example of this later in this post, so don't worry if it
sounds a bit abstract for now.

¢ Temporal Query: you can actually query events themselves to see
what happened in the past. There's not just the end result of what
happened); there's also the log of events themselves.

e Event Replay: if you want to, you can make changes to the event log to
correct mistakes and replay events from that point on to rebuild a
correct application state.

There's one important thing missing in Fowler's list though: events model
time extremely well. They are much closer to how we humans perceive
the world than CRUD is.

Think of some process in your daily life. It could be your morning routine,
it could be you doing groceries, maybe you attended a class or had a
meeting at work; anything goes, as long as there were several steps
involved.

Now try to explain that process in as much detail as possible. I'll take the
morning routine as an example:

e | get up at 5 AM

e | brush my teeth — dental hygiene is important
e | get dressed

e | go downstairs to make a coffee

e | go to my home office (with my coffee)

e Next, | read up on e-mails

| start writing this book

e

---

# Pagina 14

Thinking with events comes naturally to us, much more naturally than
having a table containing the state of what's happening right now, as with
a CRUD approach.

If you can discover a “flow of time” in something as mundane as my
morning routine, what about any process for our client projects? Making
bookings, sending invoices, managing inventories, you name it; “time” is
very often a crucial aspect, and CRUD isn’t all that good in managing it
since it only shows the current state.

I'm going to give you an example of how extremely simple event sourcing
can be, without the need for any framework or infrastructure, and where
there's no overhead compared to CRUD. In fact, there's less.

| have a blog, and | use Google Analytics to track visitors, page views, etc.
anonymously. Of course, | know Google isn’t the most privacy-focused, so
| was tinkering with alternatives. One day | wondered if, instead of relying

on client-side tracking, | could simply rely on my server logs to determine

how many pages were visited.

So, | wrote a little script that monitors my NGINX access log; it filters out
traffic like bots, crawlers etc., and stores each visit as a line in a database
table. Such a visit has some data associated with it: the URL, the
timestamp, the user agent, etc.

And that’s it.

Oh, were you expecting more? Well, | did end up writing a little more code
to make my life easier. Essentially, what we have here already is event
sourcing. | keep a chronological log of everything that happened in my
application, and | can use SQL queries to aggregate the data, for
example, to show visits per day.

---

# Pagina 15

Of course, with millions of visits over time, running raw SQL queries can
become tedious, so | added one pattern that builds on event sourcing -
projections - also known as the “read model” in CQRS.

Every time | store a visit in the table, | also dispatch it as an event. Several
subscribers handle them; for example there's a subscriber that groups
visits per day which keeps track of them in a table with two columns: day
and count. It's just a few lines of code:

class VisitsPerDay

{
public function _ invoke(PageVisited $event): void
{
DB:: insert(
‘INSERT INTO visits_per_day (day, ~count~)
VALUES (?, ?)
ON DUPLICATE KEY UPDATE ‘count’ = ‘count’ + 1',
[
$eventrdate>format('Y-m-d'),
1,
]
DE
}
}

Do you want visits per month? Per URL? I'll just make new subscribers.

Here's the kicker though: | can add them after my application is deployed
and replay all previously-stored events on them. So even when | change
my projectors or add new ones, | can always replay them from the point |
started storing events, and not just from when | deployed a new feature.

---

# Pagina 16

This was especially useful in the beginning: there was lots of data coming
in that were bots or traffic that weren’t real users. | let the script run for a
few days, observed the results, added some extra filtering, threw away all
projection data and simply replayed all visits again. This way, | wouldn't
need to start all over again every time | made a change to the data.

Can you guess how long it took to set up this event sourced project? Two
hours, from start to a working production version. Of course, | used a
framework for a DBAL and an event bus, but nothing specifically event
sourcing related. Over the next few days, | did some fine-tuning and
added some charts based on my projection tables etc., but the event
sourcing setup was very straightforward to build.

And so, here’s the point I’m trying to make: the event sourcing mindset is
extremely powerful in many kinds of projects. Not just the ones that
require a team of 20 developers to work on for five years. There are many
problems where “time” plays a significant role, and most of those
problems can be solved using a very simple form of event sourcing,
without any overhead.

In fact, a CRUD approach would have cost me way more time to build this
analytics project. Every time | made a change, | would have to wait a few
days to ensure this change was effective with real-life visits. Event
sourcing allowed me (a single developer) to be much more productive,
which is the opposite of what many people believe event sourcing can
achieve.

Now, don’t get me wrong. I’m not saying event sourcing will simplify
complex domain problems. Complex projects will take lots of time and
resources, with or without event sourcing. Event sourcing simplifies some
problems within those projects, and makes others a little harder.

---

# Pagina 17

But remember, I’m not trying to make any conclusions about the total cost
of using event sourcing or not. | only want people to realise that event
sourcing in itself doesn't have to be extremely complex, and might indeed
be a better solution for some projects, even when they are relatively small
ones.

Greg Young, the one who came up with the term “event sourcing” more
than ten years ago, said that if your starting point for event sourcing is a
framework, you're doing it wrong. It's a state of mind first, without
needing any infrastructure. | hope that more developers can see it this
way, that they remove the mental layer of complexity at first and only add
it back when actually needed. You can start with event sourcing today
without any special framework, and it might improve your workflow.

You'll notice that this book won't start with all those complex event
sourcing patterns you might have heard about before, and that might
have made you take a step back from it. Instead, we're starting with the
very essence of event sourcing and looking at the world from an event
sourced perspective. Only when we've got those fundamental basics
down, we'll start worrying about applying patterns and principles to solve
complex problems.

---

# Pagina 18

PART 1

THE BASICS

In the first part of this book, we'll focus on
all the basic building blocks required to
start with event sourcing. We'll cover the
mindset behind event-driven design,
events and the event bus: projectors, event
queries, reactors (or policies), and
aggregate roots.

This part will lay the foundation that we can
build upon later in this book, where we will
learn about complex event sourcing
patterns.

---

# Pagina 19

EVENT DRIVEN DESIGN

| once had an argument with one of my colleagues about event-driven
systems. | told him | didn’t like working with events because they are an
implicit way of programming. He understood my point of view but still told
me it was worth looking into it.

My problem with event driven systems was that whenever you'd dispatch
an event, you weren't able to see right on that spot what would happen
next. Take this example:

dispatch(new CartCheckedOut($cart—uuid));

Since one event can be handled by multiple listeners, you'd have to look
up all consumers of that event if you wanted to understand what exactly
happens whenever CartCheckedOut is dispatched. Maybe there's a
listener that sends a mail to the customer, maybe an invoice PDF is
generated, or maybe the inventory of the products added to your cart is
changed. There's no way to tell what exactly will happen without knowing
and inspecting all listeners for such an event.

It's a cumbersome way of programming — or so | thought.
Ironically, it's exactly the indirect nature of event-driven systems that

opens up a world of possibilities. That's often the case in programming.
The more flexibility required, the more complex the solution.

---

# Pagina 20

Let's start by exploring that one line of code in depth: “checking out a
cart”; we'll start with a normal implementation and work our way towards
an event-driven one, discussing the pros and cons along the way. Let's
say “checking out a cart” has two side effects:

e The product inventory is updated
e An invoice PDF is sent to the customer

One way of designing the checkout flow would be to make separate
functions or classes for each step of that process and bring them
together in a class dedicated to “checking out a cart”. | like to start from
the inside out in such cases and work my way up.

For example, we could make one class that's responsible for updating the
inventory:

class UpdateInventory

{
public function __invoke(Cart $cart): void
{
foreach ($cart>items as $item) {
$item—>productinventory—subtract($line>amount);
}
}

---

# Pagina 21

And another class that's responsible for sending the invoice to the
customer:

class SendInvoice
{
public function __construct(
private GeneratePdf $generatePdf,
) {
}

public function __invoke(Cart $cart): void
{
$pdf = ($this—generatePdf) (
new InvoiceTemplate($cart)

DE

$cart+>customer>notify(

new InvoiceForCustomer($cart, $pdf)

DE

---

# Pagina 22

Finally, we can bundle them together in a class that's responsible for
“checking out the cart”:

class CheckoutCart

{
public function __construct(
private UpdateInventory $updateInventory,
private SendInvoice $sendInvoice,
) {
}
public function __invoke(Cart $cart): void
{
$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' = now(),
IDE
($thisupdateInventory) ($cart);
($this—sendInvoice) ($cart);
}
}

| prefer to split this functionality into separate classes and inject them
using Laravel's autowiring because an example like this one tends to be
larger and more complex in reality. If we keep all code in one class, that
class will grow larger and larger, making it more difficult to test, but also
more prone to bugs if we'd need to change something in it.

| described this concept before in Laravel Beyond CRUD and called them
actions: classes that do something business-related.

---

# Pagina 23

There's a problem with actions, though: just like putting all code in a
single class, actions composed out of other actions can grow quite large
as well, but without anyone knowing. If we're not careful, there's the
possibility of ending up with a deep dependency chain that's very hard to
maintain. Even in our current example, we're already pushing the limits.
Let's visualise the dependency tree:

CheckoutCart

| updaternventory

SendInvoice
GeneratePdf
PdfGenerator

zu |

| didn't show the code of the GeneratePdf action, but you can imagine
how it uses an external PDF generator library to convert, for example, an
HTML template to a PDF.

Even with this simplified example, we're already dealing with a four level-
deep dependency chain. Now let me show you a real-life example: this is
a (slightly simplified) dependency tree of a class in a project | worked on
in the past:

MandrillGateway |

CreateInvoice
CreateInvoicePaymentJob
CreatePayment
CreateStripePayment |
SendPaymentInvitationMail
| SendTemplateMail

---

# Pagina 24

The goal of all this code is to store an invoice in the database,
asynchronously create a payment via an external payment provider, and
send a custom mail with the payment link to the customer via Mandrill.

You would never write code that's nested seven levels deep, but because
classes are injected in this example, their nested dependencies are
hidden from sight unless you start looking for them. On top of that, these
actions are very much hard-wired together. Even though the functionality
is split between classes, it's still one blob of tightly knit code, looking at it
from the outside.

Seeing a dependency graph like this made me think about the limitations
of what | considered the “simpler approach”. Suddenly the indirectness of
event-driven systems offered a lot of possibilities. If we don't need to
worry about micro-managing the next steps in the program flow, we'd
have lots more flexibility, and we'd also write more sustainable code.

So let's rethink the design: what if “checking out a cart” is an event
whereas many pieces as we'd want could hook into it? Instead of
micromanaging all the steps that come with our invoice flow, we can
register our “actions” as event handlers instead.

---

# Pagina 25

With a little refactoring, our UpdateInventory action looks like this:

namespace App\Listeners;
MI ca

class UpdateInventory
{
public function handle(CartCheckedOut $event): void
{
foreach ($event>cartitems as $item) {
$product = $item—product;

$product->inventory>subtract($line>amount);

---

# Pagina 26

And this is the SendInvoice action, now living in the App\Listeners
namespace:

namespace App\Listeners;

MI ox

class SendInvoice

{
public function __construct(
private GeneratePdf $generatePdf,
) {
}
public function handle(CartCheckedOut $event): void
{
$pdf = ($this+generatePdf) (
new InvoiceTemplate($event—cart)
DE
$cart—customer notify (
new InvoiceForCustomer($event—cart, $pdf)
DE
}
}

1. Event Driven Design

25

---

# Pagina 27

It might seem like we've only added code, but keep in mind that our
CheckoutCart action can now be written like so:

class CheckoutCart

{
public function __invoke(Cart $cart): void
{
$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' => now(),
IDE
dispatch(new CartCheckedOut($cart));
}
}

But besides moving code around, what have we gained? Well, let's look at
our schema once again:

CheckoutCart

CartChecked0:

vin

SendInvoice
GeneratePdf

| PdfGenerator
_E

---

# Pagina 28

We don't need to worry about the specific side effects in any given part
of our code, and that gives us lots of freedom. What we've discussed in
this chapter is the foundation for many principles to come. An event-
driven architecture will give us freedom and flexibility. It will make what
seems like complex problems trivial to solve, it will allow us to naturally
scale our project and more. All of this built upon the simple principle of
events.

Before we discuss all those possibilities, we need to talk about the two
key aspects of our event-driven system: the event bus and events
themselves. Those are the topics for the following two chapters.

---

# Pagina 29

THE EVENT BUS

Before learning about everything that's possible with an event-driven
system, we need to understand the two most basic concepts that
underpin it. We'll start with the event bus.

Think of the event bus as the spine of any event-driven system. It's the
core that knows about all listeners and which events they handle.

LUO

---

# Pagina 30

In its simplest form, an event bus is a class with just a few lines of code: it
keeps track of which listeners are registered for which events and will
notify them every time an event is dispatched. It's really nothing more
than this:

class EventBus

{
private array $listeners = [];
public function addListener(
string $eventName,
callable $listener
): self {
$this>listeners[$eventName][] = $listener;
}
public function dispatch(object $event): void
{
$listenersForEvent =
$this>listeners[$event::class] ?? [];
foreach ($listenersForEvent as $listener) {
$listener($event);
}
}
}

This implementation is too simple to be a production-ready event bus. A
real event bus would probably:

e be able to handle events asynchronously,

e have middleware support so that developers can hook into event
dispatching, and

* likely know how to deal with other kinds of listeners besides simple
callable objects etc.

---

# Pagina 31

While a proper event bus is an interesting piece of infrastructural
software in itself, it won't be the focus of this book. Every event sourcing
package or framework will already provide an event bus that has most of
the features described above. In this book, we're more interested in what
we can do with an event bus.

So starting from now, we'll assume that the event bus is a given and we
don't need to worry about it any longer. If you want to do some code
diving to learn more, I’d recommend starting with the League/event
package. It's a proper event bus implementation from which you can learn
quite a lot.

TESTING

Since we'll assume the event bus is always a part of the framework, we
won't discuss testing its internal workings.

Throughout this book, we'll see numerous examples of events and
listeners, and testing whether they are linked correctly is an important
step in developing our application.

Testing listeners in isolation is doable by mocking the event bus itself and
observing what listeners were triggered, but we should consider whether
such tests add much value. Later in this book, we'll discover how we
balance unit and integration testing, and the latter ones will already test
our listener configuration.

We shouldn't repeat tests for the same thing, so let's hold off on mocking
the event bus for now and see where integration tests get us in later
chapters.

---

# Pagina 32

EVENTS

In contrast to the event bus, events themselves will have much of our
focus throughout this book. It's crucial to understand what an event is, so
we'll spend this whole chapter dedicated to it.

In essence, an event is nothing more than a statement of “something
happened in the system”. It's a message that's broadcasted for anyone
who's interested in hearing it. This means that “an event” isn't by
definition only bound to our own program: complex systems might need
to broadcast events to the outside world, because other systems listen to
them.

But we're getting ahead of ourselves; first we need to agree on the details
that make an event. In some cases, the event itself is enough for listeners
to handle it. In other words: an event could be an “empty message”. The
fact that the message is sent is enough. Martin Fowler gives these kinds
of events the fitting name of Event Notification: events that are only used
as a ping for their listeners.

Such an event would be as simple as this:

class CartCheckedOut {}

You'll immediately notice that it’s difficult to come up with a good use
case for such events: a CartCheckedOut event without knowing which
cart was checked out is useless. However, you could design systems that
would listen to those notifications and in turn look in the database or
somewhere else for what exactly changed.

---

# Pagina 33

Nevertheless, you probably have the same reservations as | do: events
without any context information don't seem that useful.

That's why most events carry some kind of state with them. If events are
messages, then their data represent the message's body. Martin Fowler
calls this principle Event-Carried State Transfer: the event contains some
information to make it more useful. In the case of our CartCheckedOut
event, we could add a cart ID to indicate which cart we're talking about:

class CartCheckedOut

{
public function __construct(
public int $cartId,
) {
}
}

Note that | prefer to use public properties in events. It's been a long
standing convention in our projects that event data is read only, and
within our team we're fine keeping that rule without programmatically
enforcing it. If you don't feel confident with such a design though, you're
free to add getters and make your event properties private instead.

Event-carried state transfer poses the question though: what information
do we send with events, and more importantly, what information do we
not? Couldn’t we send the cart model as a whole, instead of only its ID?

Let's look at an example that would make the problem with such an
approach clearer. Imagine an InvoiceGenerated event that's triggered
when the invoice PDF generator has finished its job. Would you send the
PDF file itself via the event, or rather its path? If we're using events only
as an in-memory mechanism to send messages in our own codebase,

---

# Pagina 34

then the answer would be “probably both”. But what if we'd send our
messages across to other services, or maybe store a serialized version of
events in a database? Then we wouldn't be able to send the PDF itself via
the event as it would lead to significant memory issues.

These kind of problems might seem like an edge case but there's one way
of using events that | didn't mention yet, and where the question of how
to serialize events becomes very important: event sourcing.

With event sourcing, we mean that the messages in our system aren't just
broadcasted and forgotten about. Instead, every event is stored in some
kind of database or somewhere else on disk. The first advantage of doing
so is that we get a log of all events that happened in the system. More
importantly though, event sourcing doesn't use events as a mechanism to
handle secondary functionality as we often see in Laravel; instead events
themselves become the central mechanism of our system.

Take a look at our previous CheckoutCart action:

class CheckoutCart

{
public function _ invoke(Cart $cart): void
{
$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' => now(),
]);
dispatch(new CartCheckedOut($cart));
}

---

# Pagina 35

Here we dispatch the CartChecked0ut event only to handle side effects of
the cart being checked out (updating inventory and sending an invoice
PDF to the customer). What if we turned things around and “updating the
cart's status” is also considered part of those “side effects”?

Our CheckoutCart action would look like this:

class CheckoutCart

{
public function _ invoke(Cart $cart): void
{
dispatch(new CartChecked0Out(
cartId: $cart>id,
checkoutDate: now(),
ODE
}
}

The handler dedicated to updating the cart would look like this:

class CheckoutCartProjector

{
public function handle(CartCheckedOut $event): void

{
$cart = Cart::find($event—cartId);

$cart—update([
'status' => CartStatus:: CHECKED_OUT,
'checked_out_at' => $event—checkoutDate,

1);

---

# Pagina 36

Now, | realise there are a few things happening here that might seem
strange. What's that CheckoutCartProjector about? Why is the checkout
date suddenly passed into the event? We'll cover those questions, and
more, soon. First it's important to understand the second crucial part of
event sourcing. If events are stored in the database, and if everything in
our application is a side effect of those events, what would happen if we
threw away all our data except for the events, and replayed all events?
Dispatch them again, to trigger all side effects once more.

Imagine if there also was a CartCreated event and a CartItemAdded
event, stored in the database with all relevant data. We could throw away
our cart, and rebuild it based on the information saved in the stored
events. Such a collection of stored events are called an event stream: it's
a chronological list of events that belong together, for example the events
that make up one cart.

Compare this approach to traditional CRUD applications. The most
important difference is that every CRUD action will overwrite existing
data. Event sourcing only adds new data, by recording new events on top
of the old ones. You never lose information about what happened in the
past. If you want to achieve the same result in CRUD applications, you'd
have to explicitly provide logging or history infrastructure to keep track of
what happened, with event sourcing this is a given from the start.

It might seem like there's little to gain from having such a built-in log, but
we'll discover several powerful patterns that build on this simple principle
throughout this book. I’m sure you'll start to appreciate the power of
event sourcing as we progress.

---

# Pagina 37

There are some side notes to be made. With event sourcing, there are
lots of intricacies to deal with: surely we wouldn't want to send an invoice
PDF a second time to the customer when we rebuild our application? How
do we keep track of incremental IDs if everything is thrown away? How
can we make events serializable so that they can be stored ina
database?

There's a lot of ground to cover when it comes to event sourcing and we'll
need the better part of this book to manage it all, but it's already
important to understand the benefits it brings:

e stored events are a log of everything that happened in your system;

e events can be replayed, meaning you can rebuild old state, or build
new state based on old events after the fact; and

e modelling with events is a natural way of “thinking about the world” —
we'll explore this topic in the next chapter.

TESTING

As long as we respect the strict boundaries that make an event — a
simple data class without any logic — there’s no reason to write explicit
tests for them. That is: only when you use strictly typed properties.

I'm a big proponent of using PHP's type system to its full extent and, as
well as that, use whatever's available in the static analysis world to reduce
the amount of tests needed. Diving deeply into the topic of static analysis
is outside the scope of this book, but if you want to read more about it
you can read my book “Front Line PHP”.

---

# Pagina 38

MODELLING THE WORLD

In traditional CRUD applications, we usually think in terms of “entities” or
“models”. For example, when our client tells us they want us to build a
shopping cart, most of us instinctively think about what models would be
related to that feature. There's the Cart, there probably will be a
CartItem, a Customer and Product. We start with the data schema and
work our way from there towards the functionality.

When you think about it, this is actually a strange way of modelling what
happens in the real world as code. Humans don't only think in terms of
nouns like Cart and Product. Verbs are equally important as well. If you'd
ask someone to describe their real-life shopping process, it would sound
more like this:

“I go to the shop, | take a cart, | walk around the aisles, | fill my cart, |
make my way towards the cash register, and | pay the cashier.”

We think in processes, with nouns and verbs, not entities on their own. It
turns out it becomes natural to design our code in ways so that it more
closely resembles this way of thinking. And — who could have guessed it
— events are a much better starting point than models or entities to do
this.

There's CartCreated, CartItemAdded and CartCheckedOut; these events
tell so much more about what the system can actually do, compared to
just models.

---

# Pagina 39

Combine this idea with event sourcing, where the event itself is saved,
and everything else is considered a side-effect. That means that models
like Cart and CartItem are side effects — results — of the events that
happened in the system. They are one interpretation of the event stream.
What we'd call “models” in a traditional Laravel application are no longer
the source of truth - events are. Models merely give you a window to look
into the event stream. That's why from here on out, we'll not use the term
“model” anymore but call them projections instead.

We'll look at projections in depth in the next chapter because first, | want
to shift our focus back to the events. Projections are only a side effect of
those events, and events are a more accurate way of representing the

world (or a small part of it). That means that our starting point should be
by using events and worry about all their side effects later.

When a client asks you to build a shopping cart, you'll probably make
some kind of analysis before actually writing code. These could be user
stories, UML diagrams, whiteboard sketches, etc. | want to put all of
those aside for now and only focus on the most important building block:
events. We're going to design the cart system together, and we're going
to make a diagram of the process flow first.

---

# Pagina 40

“A shopping cart”, that's what we're going to make. Imagine we have a
whiteboard in front of us and a bunch of sticky notes that we can use to
visualize the process flow. What events could happen with our cart? We
could add items to it, which we could also remove again, and we could
check it out. Let's visualize those events.

Of course, “checking out a cart” means we'll also have to make a
payment. Let's add a PaymentCreated event as well.

4. Modelling the World 39

---

# Pagina 41

It's safe to say that payments might not always succeed, so we'll probably
need to make a distinction between a payment being paid, and a payment
failing.

What's still missing is some kind of end result. When a cart is checked
out, it usually results in some kind of order.

4. Modelling the World 40

---

# Pagina 42

It also makes sense that an order can be completed, meaning the client
received their products and nothing more should be done. If an order can
be completed, it makes sense that it can also be cancelled. For example:
if the payment failed, the order shouldn't continue to be processed.

4. Modelling the World

41

---

# Pagina 43

Finally, and this is a more technical one: there needs to be some kind of
“starting point”, before being able to add items to a cart. A customer will
actually need an existing cart before adding items to it. In real life, we'd
call this action “taking a cart”, but that doesn't really translate well to an
online shop. So let's call this event CartInitialized; it will probably
happen behind the scenes when a user's session starts, but it’ll be there
nevertheless.

4. Modelling the World

42

---

# Pagina 44

What we've just done with our sticky notes is called event storming — or
least, the first step of it. It's a brainstorming technique that aims to clarify
the process flow using events. Our diagram is still missing things, but
starting out with events is the way to go: they are the core building
blocks of our application, so it makes sense to begin with them.

Event storming has a few advantages. Normally you'd do event storming
sessions with your client in the same room. It's an easy way for non-
technical people to describe their expectations while making a diagram
that closely matches the actual implementation in code. Furthermore, it
can be done completely without any computers or software; you just
need a bunch of colored sticky notes, a pen and a wall to stick them to.

Our event storming session, however, isn't done yet. There's lots of
information missing still. We'll continue to work on this diagram
throughout this book. But first, we'll implement the events themselves
and figure out a way to store them.

---

# Pagina 45

STORING AND PROJECTING EVENTS

When we discussed the event bus back in chapter 3, | described how it
can support functionality like asynchronous events, middleware, etc.
Something that | didn't mention yet is that the event bus is also the entry
point for storing and replaying events in an event-sourced application. In
this chapter, we'll take the first steps towards working with stored events.

From here on out, our code samples will be written in a Laravel
application, using a package dedicated to event sourcing:
spatie/laravel-event-sourcing. This package isn't needed for you to
follow along; it only gets rid of boring boilerplate code that we'd otherwise
need to write ourselves, like an event bus as described above. This
package allows us to focus on the part where we can design an
application based on events, instead of having to deal with all kinds of
infrastructure code.

---

# Pagina 46

We ended the previous chapter with a diagram that looked like this:

Before we translate this diagram to code, it's best to discuss how were
going to group code together. Everything in our diagram is related to
carts, but there will be much more code added on top of those events. It's
good to come up with some sort of categorization, to keep our individual
parts maintainable. | like to draw some inspiration from the DDD
community and make so-called aggregates: an aggregate is a group of
code that can be considered “a whole”.

5. Storing and Projecting Events 45

---

# Pagina 47

A great source on the topic of aggregates is Eric Evans’ book called
“Domain-Driven Design”, there's also Martin Fowler who describes them
like so:

A DDD aggregate is a cluster of domain objects that can be treated as a
single unit. An example may be an order and its line-items; these will be
separate objects, but it's useful to treat the order (together with its line
items) as a single aggregate.

In other words: an aggregate represents a group of concepts that belong
together, like orders and their lines. It doesn’t make sense to work with
order lines outside the context of orders, which is why an order and its
lines can be considered an aggregate as a whole.

With that in mind, we're able to identify four aggregates in our diagram:

e the cart, responsible for customers adding and removing items to and
from their cart, up until the point of checking it out;

e the order, responsible for the flow that happens after the cart is
checked out;

e a product's inventory, which is a secondary concern when customers
are adding items to their cart; and

e the payment, which deserves its own process flow, given all the state
changes that usually come along with it.

---

# Pagina 48

Reflecting these changes on the diagram, we end up with something like
this:

For now, we're only using aggregates as a way of grouping code together,
but were going to take it a few steps further in upcoming chapters. Were
going to assign an identity to those aggregates so that all events will be
related to a specific aggregate instance. Think of it like you'd assign an ID
to a Cart Eloquent model. Instead of such an ID identifying only one
database row, it’ll be used as the identity of the group, the aggregate, as
a whole.

5. Storing and Projecting Events 47

---

# Pagina 49

Likewise, whenever an event is dispatched, it’Il originate from one of
these aggregates. It'll be crucial to be able to trace back an event to its
point of origin. For example: “this CartItemAdded event is associated with
cart number 1”. In other words, this event originated from the Cart
aggregate, and specifically the one with ID 1.

Speaking of those IDs, there's an important note to make about them. We
established that events will be the source of truth in our application,
which means that we should never rely on data that's unknown to the
event. IDs are the perfect example: if we're going to initialize a Cart, it
would normally be assigned an ID given by the database using an auto-
incrementing key. However, if we throw away our projections to rebuild
them from the event stream, we'd lose the original ID and the database
would generate a new one. Imagine there were other resources linking to
that cart with its ID, which suddenly changed because we decided to
rebuild all carts. This would result in numerous amounts of problems and
bugs.

Keep in mind our one crucial rule when it comes to event sourcing: events
are the only source of truth. If data isn’t present on an event, it can’t be
trusted. In practice, this means that we'll use UUIDs instead of IDs,
because they are much simpler to generate from the outside — you'll see
this in practice soon.

Next, as we saw in chapter 4, we should carefully think about what data
we send with events. Remember, we're going to save these messages in a
database, so it's crucial they can be properly serialized. It's best not to
store complex objects as a whole but to convert them to an easily
storable format.

---

# Pagina 50

With all of that being said, let's look at what our first event would look like,
the CartInitialized event:

<?php

namespace App\Cart\Events;

use Carbon\Carbon;
use Spatie\EventSourcing\StoredEvents\ShouldBeStored;

class CartInitialized extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public string $customerUuid,
public Carbon $date,
) {
}
}

Notice the ShouldBeStored class we're extending from, provided by the
event sourcing package. It adds functionality for serializing and
deserializing stored events. The rest is fairly simple: it's a class containing
some data which is relevant to “when a cart is initialized”. One of its
properties is the cart's UUID; as we saw earlier, it’s important to store it in
the event to be able to rebuild our application state when needed.

---

# Pagina 51

Let's take a look at another event, the CartItemAdded event:

namespace App\Cart\Events;

use Spatie\EventSourcing\StoredEvents\ShouldBeStored;
use App\Product\Price;

class CartItemAdded extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public string $cartItemUuid,
public string $productUuid,
public int $amount,
public Price $currentPrice,
) {
}
}

Besides keeping track of the cart's UUID and its own UUID, note that
we're also storing the current price and not just a reference to the product
itself. Imagine you're adding an item to a cart that has a discounted price,
which is changed by an admin right after you've added it. You still want
the old price to be used at checkout. At least: that's the business rule I've
established for this example. It might be that there are even more
complex business rules in real life, which is why the event storming
sessions are so important. By talking about the application flow with your
client, these kinds of rules are being discussed and become clear before
actually writing code.

---

# Pagina 52

Next, we need a way for our events to be dispatched and stored.
Remember our action classes? That's where we'll need to make some
changes. For example, here’s the action to initialize a cart:

class InitializeCart
{
public function __invoke(Customer $customer): Cart

{
$cartUuid = vuvid();

$event = new CartInitialized(
cartUuid: $cartUuid,
customerUuid: $customer—uuid,
date: now(),

DE
$event—handle();

return Cart::find($cartUuid) ;

---

# Pagina 53

There are a few interesting things going on, so let's go through them step
by step.

Dispatching the event

We're calling $event>handle(), a method that's provided on the
StoredEvent class by the package. This is not the best way to dispatch
and store events, and we're only doing this temporarily. In later chapters,
we'll discover better ways to handle the event flow, and we'll refactor this
example accordingly.

Returning a cart

Wherever we use this InitializeCart action, chances are we'll want to
do something with the cart after it's initialized. Imagine this action is used
in a controller, and we'd like to send the cart UUID and status back to the
customer.

Remember that Cart is a projection, a side effect of the event (we'll take
a look at it in depth in a minute). Being a projection means that we're only
able to immediately return a Cart from this action if we know that events
are handled immediately when dispatched. As we'll see later in this book,
event-driven design is a suitable technique to build asynchronous
systems or distributed systems that communicate with each other in an
asynchronous way. In those cases, we won't be able to ensure that the
projection exists immediately after the event was dispatched.

For now, we'll assume that we're working in a synchronous system and
that all events are handled immediately. This allows us to return a Cart
directly from our action.

---

# Pagina 54

What we haven't discussed yet is how such a projection is actually made
after an event was dispatched.

A projection is a database table (or any other way of storing data) that
represents one way of looking at the event stream. It doesn't have to be
the only way; it's just one interpretation of the events that happened. In
this case we'll call the projection the Cart. Since we're going to store
projections in a database, they will be normal Eloquent models as you'd
know them in a typical Laravel application. Normal, but with one
difference: projections are based on the event stream, and we're not
allowed to make changes to them from outside that stream. Remember:
events are the only source of truth! In other words: every change to our
projections should be a side effect of events.

To prevent us from forgetting this rule, the event sourcing package
introduces a new class called Projection. This class extends from
Laravel's Eloquent models as we know them, with the exception that it
prevents you from saving data directly to them — I'll show you how they
are used in a moment.

---

# Pagina 55

Let's start with what the cart projection itself would look like:

namespace App\Cart\Projections;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\EventSourcing\Projections\Projection;
use App\Cart\States\CartState;

[kk

* @property string $vvid

* @property int $total_price_excluding_vat

* @property int $total_price_including_vat

* @property CartState $state

* @property-read \App\Shop\Customer\Customer $customer

* @property-read \App\Shop\Cart\Projections\CartItem[] $items
*/

class Cart extends Projection

{
protected $casts = [
'total_price_excluding_vat' = 'integer'
'total_price_including_vat' = 'integer'
'state' = CartState::class,
lg
public function customer(): BelongsTo
{
return $this—beLongsTo(Customer :: class);
}
public function items(): HasMany
{
return $this—hasMany(CartItem:: class);
}
}

5. Storing and Projecting Events

---

# Pagina 56

As you can see, a normal Eloquent model. Note that I’ve also added the
property doc blocks for convenience. If you're unsure about that
CartState class, you can read about it in the documentation of
spatie/laravel-model-states or in Laravel Beyond CRUD; in short it’s a
class that encapsulates all state-related logic for a Cart.

The migration of our projection looks like this:

Schema::create('carts', function (Blueprint $table) {
$tableuuid('uuid');

$table=>uuvid('customer_uvid');

$table>foreign('customer_uvid')
—references('uuid')
>on('customers');

$tablestring('state');

$tableinteger('total_price_excluding_vat')—default(@);
$table->integer('total_price_including_vat')>default(0);

$table>timestamps();
});

---

# Pagina 57

Now that we have a place to store data, we'll need a place to hook into

the events and actually save the projection. The classes responsible for

listening to events and projecting data into the database are called
projectors:

namespace App\Cart\Projectors;

use Spatie\EventSourcing\EventHandlers\Projectors\Projector;
use App\Cart\Events\CartInitialized;

use App\Cart\Projections\Cart;

use App\Cart\States\PendingCartState;

class CartProjector extends Projector

{
public function onCartInitialized(CartInitialized $event):
{
(new Cart)—writeable()—create([
'uvid' > $eventcartUuid,
'state' = PendingCartState::class,
‘customer_uuid' > $event—customerUuid,
'created_at' = $event—date,
IDE
}
}

Depending on how the event sourcing package is configured, it can
automatically discover projectors and hook them up as listeners to

void

events. In this case you can assume that CartProjector is automatically

registered as a listener class, and that onCartInitialized will be called

whenever a CartInitialized event is dispatched.

---

# Pagina 58

Let's note a few things.

Writable projections

Like | said before, projections by default can’t be written to as a safety
mechanism. The only place you should make changes to projections is
within projectors. This is why you need to explicitly call writeable() on
the cart; otherwise you'd get an error when trying to save it.

Storing data

Also, note that we're not generating any new data like IDs or UUIDs in
projections: the event is the source of truth, and it contains the UUID for
this cart. The same goes for created_at: we're not generating a
timestamp when creating the projection. The cart was created the
moment the event was dispatched, not when one of its side effects were
handled.

Imagine if we threw away this Cart projection and rebuilt it two weeks
after the cart was actually initialized. We'd still want its created_at date
to be whenever the event was originally dispatched, not when the
projection was rebuilt.

Rebuilding projections

I've already mentioned “rebuilding projections” several times, but | haven't
explained how it works yet. We'll discuss this in the next chapter.

---

# Pagina 59

Before ending this chapter, let's look at one more projection: the one for
adding a cart item. Every time a cart item is added, we should add a row
inthe cart_items table and link it to the cart, but we should also update
the cart’s total price. We could calculate this kind of information on the fly
whenever we're working with a cart, but I’d say it's better to store it in the
database instead. Having this kind of information allows us to query it
directly in the database and has very little impact on our code.

In essence, we could say there are two side effects when adding an item
to a cart: the cart item itself should be added, and the cart’s price should
be updated.

---

# Pagina 60

Since CartItem is another projection, we'll add a dedicated
CartItemProjector for it. This projector doesn’t do much besides storing
the data from the CartItemAdded event as a projection in the database:

namespace Spatie\Shop\Cart\Projectors;

use Spatie\EventSourcing\EventHandlers\Projectors\Projector;
use Spatie\Shop\Cart\Events\CartItemAdded;

use Spatie\Shop\Cart\Projections\Cart;

use Spatie\Shop\Cart\Projections\CartItem;

class CartItemProjector extends Projector
{
public function onCartItemAdded(CartItemAdded $event): void
{
(new CartItem)>writeable()>create([
'uvid' > $eventcartItemUuid,
'cart_uvid' > $eventcartUuid,
'product_type' = $event—productType,
'product_id' = $event—productId,
'amount' => $event—amount,
'price_per_item_excluding_vat' >
$event—currentPrice>pricePerItemExcludingVat()

'price_per_item_including_vat' >
$event—currentPrice>pricePerItemIncludingVat()

'vat_percentage' >
$event—currentPrice>vatPercentage(),
'vat_price' >
$event—currentPrice-vatPrice(),
'total_price_excluding_vat' >
$eventgetTotalPriceExcLludingVat(),
'total_price_including_vat' >
$eventgetTotalPriceIncludingVat(),

---

# Pagina 61

Updates to the Cart should be handled by our CartProjector:

class CartProjector extends Projector

{
MI ca
public function onCartItemAdded(CartItemAdded $event): void
{
$cart = Cart::find($event—cartUuid) ;
$totalPriceExcludingVat = $cart—total_price_excluding_vat
+ $eventgetTotalPriceExcludingVat();
$totalPriceIncludingVat = $cart>total_price_including_vat
+ $eventgetTotalPriceIncludingVat();
$cart>writeable()>update([
'total_price_excluding_vat' = $totalPriceExcludingVat,
'total_price_including_vat' = $totalPriceIncludingVat,
1);
}
}

Here we can see a glimpse of the power of the indirect nature of event-
driven architectures. We didn't need one large class that knows about all
the steps there are to adding a cart item. Instead, we end up with several
small and isolated listeners that handle their specific piece of the program
flow.

The more you work with event sourcing, the more you'll appreciate this
behaviour. It's an extremely flexible way to model complex flows while at
the same time keeping individual pieces of the puzzle small and concise.

---

# Pagina 62

TESTING

I've already mentioned before that you should aim to only store simple
values in events. Not only to make serializing them easier but also to
avoid having to test several getters or static constructors.

There are, of course, cases where those methods really help out, but
remember to keep them at a minimum. If you're adding any functionality
to your event classes, make sure you write a test for it. It’s usually only a
few lines of code:

class CartItemAdded extends ShouldBeStored
{
YA

public function getProduct(): Product
{

return Product :: find($this>productUuid) ;

---

# Pagina 63

/*x* @test x/
public function test_get_product(): void

{
$product = ProductFactory ::new()—create();
$event = new CartItemAdded(
FP aw Wo
productUuid: $product—uuid,
DE
$this>assertTrue($product>is($event+>getProduct()));
}

Regarding testing projectors, we'll first cover them more in-depth and
look at testing them afterwards.

If you're following along, feel free to implement the removal of cart items
yourself. We're going to end this chapter here and continue with more
advanced projector techniques in the next one.

---

# Pagina 64

PROJECTORS IN DEPTH

Up until this point, we've covered the technical basics of event sourcing:
how to store events and project them. It might leave you wondering if
we've actually gained much by using an event-driven approach. On the
surface, it might seem like we've added several more steps to achieve the
same goal.

That perception will change with this chapter: we're going to look at what
a simple concept like projectors allow us to do.

Have you ever had a client ask about a new feature, where you had to tell
them it would only work on data that's added after the feature was
deployed? An example: imagine your client wanting to do some in-depth
analysis on customer behaviour. Maybe they'd like to identify customers
that took less than 10 minutes to check out their cart. Now, what if we
didn't keep track of the checkout date and time yet? You would need to
add a new checkout date field on the cart, which would be null for all
carts existing before this feature.

With event sourcing however, we've got more flexibility. The fact that “an
event happened” is information that's usually missing in a traditional
application where you don't keep track of every change. An event-
sourced system, on the other hand, keeps track of when events were
originally dispatched. This essentially gives us a chronological log of
everything that happened in our system.

---

# Pagina 65

So without having to change the database schema, we can solve our
client's problem, because event sourcing captures the essence of time as
well. From my experience, it's those time-sensitive questions that often
offer the most value to the business. They allow us to monitor and report
on our application flow throughout time and help us make decisions
based on those metrics after the facts.

To solve our problem of customers with a quick checkout, there are in
fact two solutions: we could either add a field on the Cart projection, or
we could make a dedicated projection for this kind or report. Let's start
with the first.

Our code is running in production and we need to add a new field to an
existing table. We'd start with a migration:

public function up()
{
Schema::table('carts', function (Blueprint $table) {
$tabledateTime('checked_out_at')—nuLlable();

---

# Pagina 66

Next, we need to make sure this field is projected as well. Let's go to our
CartProjector. The onCartChecked0ut method was already implemented:

class CartProjector extends Projector

{
Ul
public function onCartCheckedOut(
CartCheckedOut $event
): void {
$cart = Cart::find($eventcartUuid) ;
$cartwriteable()update([
'state' => CheckedOutCartState::class,
IDE
}
}

Now we need to know when the event happened. Our event itself doesn't
keep that data (since we didn't add a field for it), but there still is a way to
determine its creation date. Whenever an event is serialized to the
database, it’s wrapped in an EloquentStoredEvent model — a normal
Eloquent model. It doesn’t only store the serialized event though; it also
keeps track of some meta data, including its creation date. If we can
retrieve the stored event model for this event, we can access its data.
Luckily every event class automatically gets some meta data attached to
it, including the ID that's used to store it in the database.

Knowing all of that, retrieving the stored event is nothing more than a
normal database query:

$storedEvent = EloquentStoredEvent::find($event+>storedEventId());

---

# Pagina 67

Bringing it all together, we'd refactor our projector like so:

class CartProjector

{
Ul ci
public function onCartCheckedOut(
CartCheckedOut $event
): void {
$cart = Cart::find($event—cartUuid) ;
$storedEvent = ELoquentStoredEvent :: find(
$event—storedEventId()
DE
$cartwriteable()—update([
'state' = CheckedOutCartState::class,
'checked_out_at' = $storedEvent—created_at,
Di
}
}

However, we're not done yet! If we'd push these changes to production,
they would only affect carts that were checked out after our deploy.

Remember how | explained that event sourcing enables us to rebuild our
application state from scratch? We could essentially throw away all of our
data, except the events themselves, and rebuild everything again. That's
exactly what we're going to do: throwing away all carts and replay the
events. We could, in theory, throw away and rebuild everything, but you
can imagine how that would take lots of time. So instead of starting from
scratch, we're only going to replay the events related to carts.

---

# Pagina 68

Before replaying, we'll need a way to reset our carts table. Projectors
have a built-in solution for this: the resetState() method:

class CartProjector extends Projector

{
public function resetState(): void
{
Cart :: query()—delete();
}
Ul
}

This method is run whenever we replay the projector. The final thing to do
after deploying our changes is to actually replay this projector. This is
done with the following artisan command:

php artisan event-sourcing:replay \
"App\\Cart\\Projectors\\CartProjector"

After this command is finished, the events will have been replayed and
the cart projector would have written the checked out date to all carts,
including those in the past.

Throwing away all carts and rebuilding them can become quite expensive
over time. Imagine a production system with years of data; rebuilding all
carts could take hours, maybe even days. You wouldn’t want your system
to be down in “maintenance mode” all that time.

---

# Pagina 69

We're going to cover deployment strategies for such cases in a later
chapter, but it's also worth mentioning another solution.

Instead of changing the cart itself, we could make a new projection,
dedicated to the report our client is asking. They want to know what
customers checked out their cart in less than 10 minutes, so let's make a
dedicated table that keeps track of the amount of time a cart was active.
Here's the migration:

Schema ::create('cart_durations', function (Blueprint $table) {
$table>uvid('uvid');
$table>uvid('cart_uvid');
$table>dateTime('created_at');
$table>dateTime('checked_out_at')+nullable();
$table->integer('duration_in_minutes')>nullable();

});

And here’s the projection:

class CartDuration extends Projection
{
protected $guarded = [];

public $timestamps = [];

protected $casts = [
'created_at' => 'datetime',
'checked_out_at' => 'datetime',
'duration_in_minutes' => 'integer',

Ng

---

# Pagina 70

Finally, we'll have to make a projector. We're going to make a new class,
but we'll listen to the existing CartInitialized and CartCheckedOut
events:

namespace App\Cart\Projectors;

M

class CartDurationProjector extends Projector
{
public function onCartInitialized(
CartInitialized $event
): void {
$createdAt = EloquentStoredEvent::find(
$event—storedEventId()
)-created_at;

(new CartDuration) >writeable()—create([
'uvid' > $eventcartUuid,
'cart_uvid' > $eventcartUuid,
'created_at' = $createdAt,

1);

---

# Pagina 71

public function onCartCheckedOut(
CartCheckedOut $event
): void {
$checkedOutAt = Carbon::make(
ELoquentStoredEvent :: find(
$event—storedEventId()
)—created_at

DE
$cartDuration = CartDuration:: find($event—cartUuid);

$durationInMinutes = $checkedOutAt
+diffInMinutes($cartDuration+>created_at);

$cartDuration>writeable()>update([
'checked_out_at' = $checkedOutAt,
'duration_in_minutes' => $durationInMinutes,

1);

Whenever a cart is initialized, this projector will create a new
CartDuration projection, and store the date the event was triggered.
Note that we're repurposing the cart’s UUID as the duration’s UUID. Since
Cart and CartDuration are a one-to-one relation, it's OK to reuse it.
Technically you wouldn't even need a dedicated UUID for this projection,
but Laravel expects it to be there nevertheless.

Next, when a CartCheckedQut event is triggered, we update the existing
CartDuration for that cart, and calculate the duration in minutes. When
this projector is run for previously dispatched events, it will create a new
CartDuration for all existing carts because of the CartInitialized
event, as well calculate the duration when those carts were finally
checked out.

---

# Pagina 72

The only thing left to do is deploy these changes, and replay the events
on our newly created projector:

php artisan event-sourcing:replay \
"App\\Cart\\Projectors\\CartDurationProjector"

You can see how we've created another interpretation of the same event
stream by creating a new projector that listens to the same events. It's
once again an illustration of how events are the only source of truth, and
projections are only a side effect.

Besides being able to act upon things that happened in the past, there's
another benefit we've gained: once our CartDuration projections are
generated, it’s very easy to read from them. We don't have to do any in-
memory calculations or database joins: the data is right there, whenever
we need it, in the right format. This also means that you could make
dedicated projections for specific pages, even when those projections are
based on the same event stream. No need to dynamically build an admin
dashboard based on the projected carts. Let's just make a dedicated
projection for that dashboard.

Finally, there's no more fear of missing out: you can add however many
projections you want after your application has gone into production. As
long as the events are stored, you're free to replay them as many times
and in whatever way you'd like. We'll cover the power of projections even
further when we discuss CQRS, a topic for a later chapter.

---

# Pagina 73

TESTING

Projectors usually don't do much more than moving data from events to
projections. A classic projection test would consist of manually sending
an event to a projector, and asserting whether the right projection was

made.

/*x* @test x/

public function cart_initialized(): void

{
$projector = new CartDurationProjector();
$event = CartInitializedFactory ::new()—create();
$projector>onCartInitialized($event);

$cartDuration = CartDuration:: find($event—cartUuid);

$this-assertNotNull($cartDuration);

---

# Pagina 74

In case of the cart duration calculation, there's a bit more to test:

/*x* @test x/
public function cart_checked_out(): void

{

$projector = new CartDurationProjector();

$cartDuration = CartDurationFactory::new()
+createdAt(Carbon::make('2021-01-01 10:00'))
>create();

$event = CartCheckedOutFactory ::new()
+>withCart($cartDuration>cart)
—createdAt(Carbon::make('2021-01-01 10:25'))
create();

$projector>onCartChecked0ut($event);
$cartDuration>refresh();
$this>assertEquals(

25,

$cartDuration+>duration_in_minutes

DE

What we haven't tested yet is whether these projectors actually listen to
the right events. That's something we'll come back to later when we're
writing integration tests.

Caveats

Before ending this chapter, | need to mention a few caveats.

---

# Pagina 75

The first one | mentioned already: replaying events can be time-
consuming. There are cases where this isn't a problem, but sometimes
you need to be aware that your deployment strategy might become more
complex.

Next, there's also the matter of which data to store in events. While
making changes to projections is easy, making changes to events (like
adding a property or removing one) is very difficult. Changing an event
might have big consequences when replaying them. This is also a topic
we'll spend a chapter on later in this book.

Despite these caveats, | think there's lots of value in using an event-
sourced system. While some problems are harder to solve because of
event sourcing, others become trivial. We'll dedicate the future chapters
to further exploring everything that’s to be gained from using event
sourcing. Even more is possible, thanks to the simple concept of storing
events.

---

# Pagina 76

EVENT QUERIES

While projections are a powerful tool, they also have their shortcomings.
Imagine your client asking for different kinds of reports. In that case,
there might be some overhead to making a dedicated projection for every
single report. If reports need to be filterable on top of that, you might end
up with lots of iterations of the same projection.

Take this example: your client wants a report that shows earnings for
products for a given period. In other words: both product and period are
two variables. It would be impossible to generate a row for every possible
period and product combination.

One way of solving such a problem with projections is to have a
normalized data set, and group them together on the fly. You could keep
a projection that lists earnings per product per day and filter and
aggregate that data based on the user's request.

That is a valid approach to the problem, though there's an easier solution
that skips the need for using an intermediate projection table: event
queries.

An event query is a class that gathers a bunch of events and replays
them on the fly. The difference with replaying projections is that an event
query keeps track of “application state” exclusively in-memory: it won't
store anything in a database. Every time you perform an event query, it
will rebuild its internal state again. This principle allows you to build a

---

# Pagina 77

highly customizable query that can expose results based on the user's
needs.

Let's start with our event query class:

namespace App\Reports;

use Illuminate\Support\Collection;

use Spatie\EventSourcing\EventHandlers\Projectors\EventQuery;

use Spatie\EventSourcing\StoredEvents\Models\
EloquentStoredEvent;

use Spatie\Period\Period;

class EarningsForProductAndPeriod extends EventQuery
{
public function __construct(
private Period $period,
private Collection $products
) {
M

7. Event Queries

---

# Pagina 78

Whenever we create a new event query, we'll want to load the related
events into memory. We've already seen that events are stored in the
ELoquentStoredEvent model, and that we can use it to query our stored
events:

public function __construct(
private Period $period,
private Collection $products
) {
ELoquentStoredEvent :: query()
—whereEvent (OrderCreated :: class)
—whereDate(
'created_at', '=', $this—-period—getStart()
)
—whereDate(
'created_at', '<', $this>period>getEnd()
)
—cursor()
>each(
fn (EloquentStoredEvent $event) >
$this apply ($event—toStoredEvent())

Since there are potentially millions of events stored in our database, it’s
best to keep performance in mind:

e we filter events based on their type - we're only interested in
OrderCreated events; next

e we filter on the period to further narrow our query; and finally

e we use a cursor to load stored events incrementally instead of loading
all of them into memory at once.

---

# Pagina 79

With all relevant events available, we loop over them and apply them
using $this—apply(). Under the hood, this method looks for event
listeners on the query class itself, and calls those listeners as if the event
was dispatched just now; much like replaying events for a projector. Such
a listener is a protected method on the event class itself, and looks like
this:

class EarningsForProductAndPeriod extends EventQuery
{
M ca

private int $totalPrice = 0;

protected function applyOrderCreated(
OrderCreated $orderCreated
): void {
$orderLines = collect(
$orderCreatedorderData->>orderLineData

DE

$totalPriceForOrder = $orderLines
—>filter(function (OrderLineData $orderLineData) {
return $this>products—>first(
fn(Product $product) >
$orderLineData>productEquals($product)
) # null;
})
>sum(
fn(OrderLineData $orderLineData) >
$orderLineData>totalPriceIncludingVat

DE

$this>totalPrice += $totalPriceForOrder;

---

# Pagina 80

Let's go through this step by step. The first thing you should note is that
whenever a cart is checked out, an order is created. That's why we listen
to the OrderCreated event: it's the proof the sale actually happened.

If events tend to grow large in data, it might be a good idea to use data
transfer objects in them. That's exactly what happens with those
OrderData and OrderLineData objects. They are simple objects
containing data that can be serialized.

Next, we filter our collection of order lines by the products in them. We're
only interested in products that match our predefined filter.

Finally, we add all the earnings from individual order lines together, and
increase our internal totalPrice value. Remember that we're applying
event after event, so we need to keep track of the grand total using an
instance variable.

After all events are applied, the only thing left to do is expose the internal
totalPrice to the outside world:

class EarningsForProductAndPeriod extends EventQuery
{
M

public function totalPrice(): int
{

return $this>totalPrice;

---

# Pagina 81

With all of this in place, we're now able to generate these reports on the
fly, in memory:

$report = new EarningsForProductAndPeriod(
Period::make('2021-01-01', '2021-02-01'),
$collectionOfProducts,

DE

$report—totalPrice();

In a way, you can think of event queries as projectors and projections
combined: instead of manually replaying events into a database, were
replaying them on the fly in memory.

Event queries aren’t the solution to all problems, but they are quite useful
to solve specific questions that only need a relatively small amount of
events and lots of flexibility. Also note that you're free to listen to multiple
events within the same event query, and that you can expose whatever
state you'd like.

---

# Pagina 82

TESTING

Event queries are isolated components, making them easy to test. All we
need to do is seed some events and assert that the correct result is
calculated:

/*x* @test x/
public function total_price_is_calculated(): void
{

$eventFactory = OrderCreatedFactory::new();

$eventFactory
—withTotalPrice(10_00)
—onDate('2021-01-11')
create();

$eventFactory
—withTotalPrice(15_00)
—onDate('2021-01-10')
create();

$eventFactory
—withTotalPrice(15_00)
—onDate('2021-02-10') // Should not be counted
create();

$collectionOfProducts = collect([/* .. */]);

$report = new EarningsForProductAndPeriod(
Period::make('2021-01-01', '2021-02-01'),
$collectionOfProducts,

DE

---

# Pagina 83

$this>assertEquals(25_00, $report—totalPrice())

We'll build upon the idea of event queries even further in a future chapter,
but first we're going to look at a crucial missing piece in order to manage
event flow.

---

# Pagina 84

CHAPTER 8
REACTORS

With stored events, projectors and event queries, we already have a basic
toolset to design an event-driven system. There's still something
important missing, though. Let's look at part of our event flow diagram
and discover what's wrong:

8. Reactors 83

---

# Pagina 85

Previously, we said that product inventory would be updated whenever a
customer adds an item to a cart. That poses the question: how do we
make sure this actually happens? In essence, we need a way to
automatically react when an event happens to continue the flow. As
you've guessed from the title, these kinds of classes are called reactors.
Other popular names for the same concept are “process manager” or
“policy”; sometimes you can see them being used to create “sagas”, a
topic we'll touch in another chapter. I’m making sure to list all these
names, because depending on what literature you read or framework you
use, they are named differently.

The idea is always the same, though: these classes provide a mechanism
to keep the event flow going without user interactions. In this chapter,
we'll build some reactors together and discover what they allow us to do.
First, we'll have to make a few changes to our diagram.

---

# Pagina 86

Let's start by adding actions to it: the classes that triggered the events.
You'll note that often the action name and event name are similar to each
other.

RemoveProduct

AddProduct
Inventory

Inventory

Initialize
Cart

Add
CartItem

Remove
CartItem
Checkout
Cart

Even though the names are related, it's important to understand the
differences between them: actions are used to set up and prepare the
scene, while events are a statement that something happened in our
system. You could say that actions are the “user interface” for developers
who are building controllers, jobs, etc.; it's a way to reach into the
underlying system.

8. Reactors 85

---

# Pagina 87

Also note that according to the official event storming grammar, the blue
cards should be called “commands”. We'll discuss the differences
between actions and commands in chapter 14. For now, we can assume
they are the same.

Speaking of developers using actions in controllers: there's another type
of sticky note we're going to add to our diagram. These ones are used to
visualize where or by who actions are triggered. This could, for example,
be a user sending an HTTP request via a controller:

AddProduct RemoveProduct

P Initialize
Cart

Add
CartItem

Remove
CartItem
a | |

Checkout
Cart

8. Reactors 86

---

# Pagina 88

It's pretty clear that all cart events are the direct result of a user clicking a
button somewhere on the website. So what about managing product
inventory? Every time an item gets added or removed, we should update
the inventory accordingly. These are the places we'll use reactors.

Reactors are actually nothing more than normal event listeners. Unlike
projectors, reactors won't be replayed, so they are only run once after an
event is dispatched. This is the perfect mechanism for triggering an event
automatically after another one, in our case: updating the inventory after
an item was added or removed.

---

# Pagina 89

First, we're going to complete our diagram further, and then we'll code our
first reactor. The convention within event storming is to use purple notes
for these types of automatic processes that trigger something else. If you
say “when this happened, then that should happen next”, you should use

a purple note.
InventoryFor
AddedCartItem AddProduct
Reactor Inventory
LÌ
InventoryFor RemoveProduct
RemovedCartItem Inventory
Reactor
Initialize
Cart
Add
CartItem

Remove
CartItem

Checkout
Cart

As you can see, | prefer to use very clear names here, even though they
are a bit longer. | find it essential for a name to be absolutely clear about
what it does: “this is the reactor that handles inventory updates when a
cart item is added” seems to me like the best description possible.

8. Reactors 88

---

# Pagina 90

We'll also add some arrows between the events and the corresponding
reactors to clarify this flow:

InventoryFor
AddedCartItem
Reactor

InventoryFor
RemovedCartItem
Reactor

8. Reactors

89

---

# Pagina 91

Now that we know the flow of our event diagram, we're going to write the
actual code. Let's start with an empty reactor class:

namespace App\Inventory\Reactors;

use Spatie\EventSourcing\EventHandlers\Reactors\Reactor;

class InventoryForAddedCartItemReactor extends Reactor
{
}

Technically, it’s possible to have several listeners in one reactor, but
because they are such a crucial part in managing the process flow, | find
it best to only have one listener per reactor. In this case: we want to listen
for the CartItemAdded event, and remove available inventory as the
result.

class InventoryForAddedCartItemReactor extends Reactor
{
public function onCartItemAdded(
CartItemAdded $cartItemAdded
): void {
$product = Product::find($cartItemAdded—productUuid);

(new RemoveProductInventory)(
$product,
$cartItemAdded—amount,

DE

If we were to describe this reactor, we'd say something like “when a cart
item is added, we'll look up the product associated with that cart item and
remove its inventory”.

---

# Pagina 92

This is a very simple example, though. Let's make it a bit more interesting.
Let's say not every product has inventory, instead some have an endless
supply (think about digital products). You can check for these kinds of
conditions in a reactor and act accordingly:

class InventoryForAddedCartItemReactor extends Reactor
{
public function onCartItemAdded(
CartItemAdded $cartItemAdded
): void {
$product = Product:: find($cartItemAdded—productUuid);

if (! $product+hasInventory()) {
return;

(new RemoveProductInventory) (
$product,
$cartItemAdded—amount,

Ng

---

# Pagina 93

While moving the event flow forward is a crucial task of reactors, they can
handle other things as well. Imagine you have to send a mail to the
customer as the result of the OrderCompleted event; you wouldn't want
this mail to be re-sent every time events were replayed. It only needs to
happen once, and that’s exactly what we'd use a reactor for. Such a
reactor would look like this:

class MailCompletedOrderReactor extends Reactor
{
public function onOrderCompleted(
OrderCompleted $orderCompleted
): void {
$order = Order:: find($orderCompleted—orderUuid);

$order-customer+>notify(new OrderCompletedMail($order));

---

# Pagina 94

TESTING

Testing reactors on their own is very similar to unit testing projectors: we
can manually make a reactor instance, and pass it an event. It could look
something like this:

public function a_mail_is_sent_after_completing_the_order()

{

Notification::fake();

$event = OrderCompletedFactory ::new()—create();
$reactor = new MailCompleted0rderReactor();
$reactor->onOrderCompleted($event);

$order = Order::find($orderCompleted>orderUuid);

Notification:: assertSentTo(
[$order>customer],
OrderCompletedMail::class

DE

Note that reactors will probably always deal with side effects and that's
why faking or mocking will be crucial with them. There's a specific issue
with that when it comes to using actions: they are difficult to mock. We'll
discuss these shortcomings in the command bus chapter.

Besides testing the reactor itself, we also want to test whether it handles
the right event. | prefer to write a few integration tests to check whether
the whole flow works. I'll show how to write such tests at the end of the
next chapter, because it brings everything together.

---

# Pagina 95

As you can imagine, reactors are an indispensable part of our event-
driven toolset. They make complex process flows possible and still allow
for a decoupled, event-driven system.

There is one more missing piece we need to look at in-depth, and that
one we'll cover in the next chapter.

---

# Pagina 96

AGGREGATE ROOTS

A common use case in any application is to make decisions based on
state. For example: “a cart cannot be checked out when it's empty” or “a
cart should at least have $20 in it before free shipping”. We should
discuss where we're going to handle these kinds of business rules.

Until now, we've been interacting with aggregates and their related
projections via actions, so they are probably the first idea that comes to
mind on where to handle business logic. It's not the ideal place, though:
actions are already concerned with translating user input to structured
data that our events can work with. As well as that, this approach would
spread core business functionality across several classes and often result
in code duplication.

Let's entertain the idea of having one entry point into our aggregate, one
that knows about all business rules and can interact with the underlying
code. The DDD community calls this concept an aggregate root. Here's
Martin Fowler again, explaining them:

An aggregate will have one of its component objects be the aggregate
root. Any references from outside the aggregate should only go to the
aggregate root. The root can thus ensure the integrity of the aggregate
as a whole.

---

# Pagina 97

We can still use actions as a way to interact with the aggregate root, but
the aggregate root is the core component to interact with.

Let's look at an example: “a cart cannot be checked out if there are no
items in it”. Originally, the CheckoutCart action would have looked
something like this:

class CheckoutCart

{
public function __invoke(Cart $cart): Cart
{
(new CartCheckedOut(
cartUuid: $cartUuid,
date: now(),
))+handLe();
return $cart—refresh();
}

---

# Pagina 98

Let's start by creating our first aggregate root and move some code
around. This is the CartAggregateRoot:

namespace App\Cart;

use Spatie\EventSourcing\AggregateRoots\AggregateRoot;

class CartAggregateRoot extends AggregateRoot

{
public function checkout(): self
{
$this+>recordThat(new CartCheckedOut(
cartUuid: $this-uuvid(),
date: now(),
));
return $this;
}
}

The first thing to note is that CartAggregateRoot extends from the
abstract AggregateRoot class. Similar to projectors and reactors, this
class adds basic functionality in dealing with events. Specifically, it adds
a recordThat() method which we should use instead of calling handle()
directly on the event.

On top of storing and dispatching events, recordThat() does one more
thing: it automatically adds a UUID to the events it’s recording. This UUID
has a very important purpose, so let's discuss it in depth.

Every cart has its own unique identifier. We've seen before that we
generate a UUID when calling the InitializeCart action, and pass that
UUID to our CartInitialized event. In the end there's a projector that
uses this UUID and creates a new Cart projection with it.

---

# Pagina 99

Does this UUID only represent the identity of the Cart projection, or does
it represent something more? When we think about the meaning of “a
cart”, we could say it's more than only its projection. “A cart” is the result
of a stream of events, where a Cart projection is simply one of the side
effects of that event stream. Our cart isn’t just one row in a database with
a UUID - it’s a collection of events and projections. It's this collection that
we call the “aggregate”, so naturally the UUID for “a cart” doesn't only
identify one projection, but the aggregate as a whole. It's the aggregate
root that stores this UUID and automatically attaches it to all recorded
events.

So, where does this UUID come from? Exactly the same place as before:
it's generated in the action when initializing the cart. Instead of directly
passing it to events, we use it to retrieve an aggregate root:

class InitializeCart

{
public function __invoke(Customer $customer): Cart

{
$cartUuid = vuvid();
$cartAggregateRoot = CartAggregateRoot :: retrieve(
$cartUuid
DE
MI ca

return Cart::find($cartUuvid);

---

# Pagina 100

If the UUID of an aggregate root is attached to all of its events, that
means we can also retrieve the previously stored events from the
database for that aggregate root. Those events can be replayed internally
every time an aggregate root is retrieved. Does that sound familiar? It's
exactly what we did with event queries.

There's one important difference, though: event queries are used to query
the existing events; they represent a read-only model of an event stream.
However, aggregate roots will use those previous events to make new
decisions, which means that an aggregate root's state shouldn’t be
tampered with from the outside.

Let's look again at our checkout method: we're not allowed to continue if a
cart is empty. Instead of querying projections to determine whether our
business rules are valid, we can look at the events themselves. Every time
an item gets added, we'll keep track of it in our aggregate root. Every time
one gets removed, we'll do the same.

---

# Pagina 101

Tracking such changes to build its internal state is done in separate
protected methods on the aggregate root. You don't need to handle every
event if it's not necessary, and you have the flexibility to make changes to
an aggregate root's internal state whenever you want: nothing is
persisted, so you don't have to worry about data migrations. Let's imagine
two more methods on our CartAggregateRoot: addItem and removeltem:

class CartAggregateRoot extends AggregateRoot
{
M ca

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
$this+recordThat(new CartItemAdded(
cartItemUuid: $cartItemUuid,
productUuid: $product—uuid,
amount: $amount,

;
return $this;
public function removeItem(CartItem $cartItem): self
{
// Check whether the item actually exists in this Cart..
$this+recordThat(new CartItemRemoved(
cartItemUuid: $cartItem—uuid,

));

return $this;

---

# Pagina 102

These two methods record the events, but they don't apply to any state.
Remember that an aggregate root is rebuilt from scratch every time it's
retrieved, so we must split “recording events” and “managing state”. When
replaying events, only the state-related methods should be called, not the
original event recording.

These listener methods are exactly what you'd expect them to be, just
like with event queries:

class CartAggregateRoot extends AggregateRoot

{
Wo
private array $cartItems = [];
protected function onItemAdded(
CartItemAdded $event
): void {
$this cartItems[$eventcartItemUuid] = true;
}
protected function onItemRemoved(
CartItemRemoved $event
): void {
unset ($this>cartItems[$eventcartItemUuid]);
}
}

In our case, we only need to know whether a cart is empty or not.
Keeping track of added items via a simple array does the job.

---

# Pagina 103

Let's go back to our checkout() method now. Here we can do a check on
whether the cart is empty or not:

class CartAggregateRoot extends AggregateRoot
{
MI ca

public function checkout(): self

{
if (count($this>items) = 0) {
throw new EmptyCartException();
}
$this+>recordThat(new CartCheckedOut(
date: now(),
));
return $this;
}

---

# Pagina 104

And let's not forget to check whether a cart item actually exists before
removing it too (we skipped over that part at first because we didn't have
our local state yet):

class CartAggregateRoot extends AggregateRoot

{
Ml ca
public function removeItem(CartItem $cartItem): self
{
if (! isset($this>items[$cartItem->uvid])) {
throw new CartItemNotFound();
}
$this>recordThat(new CartItemRemoved(
cartItemUvid: $cartItem—uuid,
));
return $this;
}
}

Note how we throw exceptions from our aggregate roots to indicate
something is wrong. It isn’t an aggregate root’s task to determine how an
invalid operation is handled. It should only signify that something is
wrong. The developer should handle these exceptions on another level.

In some cases, exceptions are merely there to prevent a truly invalid
operation from happening, which only would occur if the developer made
a mistake during coding. These kinds of exceptions are fine to hard-crash
since they should be properly handled before deploying. You can think of
those exceptions as a last line of defence against ourselves, when we
need to come back to a codebase months, maybe even years after we
originally worked in it. It's plausible that we forget some intricate details of
our system over time, and it's good to know there's a safety net in place.

---

# Pagina 105

Other exceptions have valid feedback for the user, though. For example, a
cart that cannot be checked out because it's empty, should be
communicated to the user. Controllers can catch those exceptions, and
add, for example, validation errors or flash messages to get the feedback
back to the user. What's most important is that the aggregate root
detected the problem and didn't have to worry about how to handle it.

In essence, we can think of our aggregate root as a state machine: it
keeps track of state internally, and can make decisions based on that
state, such as whether an exception is thrown or whether an event is
recorded. Whenever we retrieve an aggregate root, its state is restored
based on the previous events. This is also called reconstitution, which
could be considered as “rebuilding”.

---

# Pagina 106

| mentioned that the aggregate root's UUID is automatically added to its
recorded events. Let's return to our CartProjector and see how we can

access it:

class CartProjector extends Projector

{

MI

public function onCartCheckedOut(
CartCheckedOut $event
): void {
$cart = Cart::find($event->aggregateRootUuid());

$cartwriteable()update([
'state' = CheckedOutCartState:: class,
'checked_out_at' = $event—date,

1);

Every event that's recorded within an aggregate root will have this
aggregateRootUuid() method. While it's a handy shorthand, it sometimes

might become difficult to know where a specific event was recorded and

thus what aggregate root it's linked to.

---

# Pagina 107

Personally, | find it easier to explicitly store the aggregate root UUID on
the event and give it a proper name, like so:

class CartCheckedOQut extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public Carbon $date,
d{
}
}

You can fill in the cart UUID from within the aggregate root when
recording the event by using the uuid() method.

class CartAggregateRoot extends AggregateRoot
{
HM

public function checkout(): self

{
if (count($this>items) == 0) {
throw new EmptyCartException();

$this+recordThat(new CartCheckedOut(
cartUuid: $this—-uuid(),
date: now(),

;

return $this;

---

# Pagina 108

Feel free to use whatever style fits you and your team the best.

There's one more thing to mention: how to use these aggregate roots
from the outside. It's actually pretty straightforward; here’s an example of
using it in the CheckoutCart action:

class CheckoutCart

{

public function __invoke(Cart $cart): Cart

{
$cartAggregateRoot = CartAggregateRoot::retrieve(

$cart>uvid

DE
$cartAggregateRoot—checkout()—persist();
return $cart—refresh();

}

---

# Pagina 109

Note the persist() method on the aggregate root: the aggregate root
will hold off on storing events and dispatching them to the outside until
persist() called. Persisting makes sure you're only storing events when
all business rules have been checked. Take, for example, an action to add
multiple items at once:

class AddCartItems
{
public function __invoke(
Cart $cart,
Product ...$products
): Cart {
$cartAggregateRoot = CartAggregateRoot::retrieve(
$cart—uuid

DE

foreach ($products as $product) {
$cartAggregateRoot>addItem(
cartItemUuid: uvuid(),
product: $product,
amount: 1,

DE

$cartAggregateRoot—persist();

return $cart—refresh();

If we were adding ten products and there was a problem when adding the
third one, we wouldn't want some events to have been stored and some
not. That’s the safety we get from using persist().

---

# Pagina 110

TESTING

Testing aggregate roots can be done on several levels. Since they contain
your application’s core functionality, it's crucial to test them right.

First, there's unit testing: testing aggregate roots in isolation. The event
sourcing package has built-in support for these kinds of tests by allowing
you to create an aggregate root fake. These kinds of fakes add useful test
methods to do assertions on recorded events, but also won't trigger any
side effects like reactors or projectors.

The idea of such tests is as follows:

e set up the aggregate root fake with a set of previously recorded
events;

e do something with the aggregate root;

e assert that either exceptions were thrown or new events were
recorded.

---

# Pagina 111

Here's one example, but remember to check out the test suite in the shop
package as well:

/*x* @test x/
public function can_add_item(): void
{
CartAggregateRoot :: fake(self :: CART_UUID)
+given([
$this+>cartInitializedFactory>create(),
1)
when(function (CartAggregateRoot $cartAggregateRoot) {
$cartAggregateRoot->addItem(new AddCartItem(
self ::CART_UUID,
self::CART_ITEM_UUID,
$this+product,
1
));
})
—assertRecorded([
$thiscartItemAddedFactory—create(),
IDE

Aggregate root fakes are a powerful tool for writing tests, so make sure to
read the documentation of the event sourcing package when you're going
to use them.

---

# Pagina 112

Next, there are integration tests that check whether the flow works as a
whole. | like to start with actions in these kinds of tests and assert that
projections and other expected side effects are correctly handled.

/*x* @test x/
public function test_add_item(): void

{
$product = ProductFactory ::new()—create();
$cartItem = (new AddCartItemAction)(
cart: $this cart,
product: $product,
amount: $amount,
DE
$thisassertEquals(1, $this>cart—refresh() items count());
$thisassertTrue($cartItem—product—is($product));
}

Remember that you don't need redundant tests but also that your aim is
to cover as much code as possible. You'll need to balance the number of
unit tests and integration tests throughout your project. Unfortunately,
there's no fixed formula to determine whether you need to write a unit
test, integration test, or a combination of both. You'll have to make these
kinds of decisions on a case-by-case basis.

| find though, that aiming for as much coverage with as little as possible
overlap between unit tests and integration tests is often a great way to
start.

---

# Pagina 113

ADVANCED
PATTERNS

Now that we understand our basic building
blocks — the event bus, events, projectors,
event queries, reactors and aggregate
roots — it's time to start applying them to
real-world examples. You know from
experience that the real-world is always

significantly more difficult to comprehend
compared to examples in isolation.

We'll still work with our example project, but
we're going to address real-world problems
I've encountered in real-world projects.

This is the part where you'll actually learn
what it feels like to use event sourcing in
practice, outside of a book.

---

# Pagina 114

STATE MANAGEMENT IN AGGREGATE ROOTS

Using aggregate roots as the place to bundle business logic has many
benefits, but they also have the potential to become large and complex.
During the next two chapters, we'll discuss ways to prevent such
problems from happening and to keep aggregate roots concise and
maintainable.

---

# Pagina 115

As we've discovered in the previous chapter, aggregate roots are, in
essence, a state machine, and one common issue that causes aggregate
roots to grow is state management. Something that often comes with
state management is checking whether an action may be performed in
the current state which is a common use case in aggregate roots. For
example, you might want to know whether a cart is checked out or not or
whether it is empty or not. Early in my programming career, | often used
booleans to represent this kind of state:

class CartAggregateRoot extends AggregateRoot

{
private bool $pending = true;
private bool $checkedOut = false;
private bool $failed = false;
private bool $paid = false;
Wo

}

Managing such boolean flags becomes a bit of a hassle. Even this small
example already allows for 2%4 — that is 16 possibilities. In a recent
project of mine, we identified 7 possible boolean flags in one aggregate
root, resulting in 128 different combinations. Mind you, not all 128
combinations made sense, but can you imagine having to deal with all of
those possibilities in your head?

You can see why it's best to avoid boolean flags to represent state,
especially in aggregate roots. We're going to discuss two alternative ways
to deal with state and to avoid the problems that come with boolean
flags.

---

# Pagina 116

The first solution is to represent state as a single field with several
possible values. You could use a string field or an enum. With enums
available as of PHP 8.1, I'm going to use them in our example:

enum CartStatus {
case pending;
case checkedOut;
case failed;
case paid;

Our aggregate root would look like this:

class CartAggregateRoot extends AggregateRoot
{

private CartStatus $status;

public function __construct()
{

$thisstatus = CartStatus:: pending;

---

# Pagina 117

By setting a state in the constructor, we make sure this aggregate root
always has a valid state as soon as it exists. Whenever events are
applied, we can change the state of this aggregate root accordingly:

class CartAggregateRoot extends AggregateRoot

{
VA
protected function applyCheckedOut(
CartCheckedOut $event
): void {
$this status = CartStatus::checked0ut;
}
protected function applyFailed(
CartFailed $event
): void {
$this status = CartStatus:: failed;
}
protected function applyPaid(
CartPaid $event
): void {
$this status = CartStatus:: paid;
}
}

Every time an aggregate root is retrieved and its events are reconstituted,
our state will be automatically be updated to the current one.

---

# Pagina 118

Thanks to this state field, we can now write simple checks instead of
micromanaging boolean flags:

class CartAggregateRoot extends AggregateRoot
{
MI ca

public function addItem(/* .. x/): self

{
if (! $this>status = CartStatus::pending) {
throw new InvalidCartStatus();
}
W «x
}

public function checkout(/* .. x/): self

{
if (! $this>status = CartStatus::pending) {
throw new InvalidCartStatus();
}
Wo
}

public function pay(/* .. */): self

{
if (! $thisostatus == CartStatus::checked0ut) {
throw new InvalidCartStatus();
}
Wo
}

10. State Management in Aggregate Roots

117

---

# Pagina 119

public function fail(/* .. x/): self

{
if (! $thiststatus == CartStatus::checkedOut) {
throw new InvalidCartStatus();
}
Wo
}

While a single state field works fine in many situations, there are cases
that require a more complex solution. Imagine our cart has a special kind
of state: it can be locked by an admin user. Being locked means that no
items can be added or removed anymore, but the cart can still be
checked out. In addition, if a cart payment fails when it’s locked, it should
stay in its failed state whereas it should transition back to pending if the
cart wasn't locked.

We could model this locking mechanism as a boolean, combining that one
with our existing state field and it would probably work fine in this case.
But can you imagine a few more such rules popping up? If that's the case,
you'll be needing a more robust solution to prevent boolean flags from
polluting your aggregate root once more. To do this, we'll use the state
pattern. Using the state pattern, we represent each state with a
dedicated class, and each of those classes can model the business rules
unique to that state.

---

# Pagina 120

We'll start by making changes to our aggregate root. By doing so, we'll
get an idea of what kind of functionality our state classes should provide.
| like working backwards in this case to prevent making the solution more
complex than it needs to be. So first, we'll write some failing code in our
aggregate root and afterwards fix it by building our state classes.

There are a few interesting use cases that our aggregate root should
support:

e locking a cart;

e determining whether adding an item is allowed based on the lock state;
and

e deciding what the next state should be after failing a cart, also based
on the lock state.

We'll look at those three scenarios in isolation. First, let’s set up our
aggregate root and take it from there:

class CartAggregateRoot extends AggregateRoot
{
private CartState $state;

public function applyLock(CartLocked $event): void
{

// We should mark our current state as locked

public function addItem(/* .. x/): self
{
// Are we allowed to make changes to the cart?
if (! $this>state-+changesAlLlowed()) {
throw new CannotChangeCart();

---

# Pagina 121

protected function applyFailed(CartFailed $event): void
{
// Do we transition to pending or failed?
$thiststate = $this>state+>nextState();

Having started from our aggregate root, it's clear that our state needs to
provide at least two methods: changesAllowed() and nextState(). We're
at the point where we can create an abstract CartState class:

abstract class CartState

{

abstract public function changesAllowed(): bool;

abstract public function nextState(): CartState;

Next, we implement this class for all our states, four in total:

class Pending extends CartState

{
public function changesAllowed(): bool
{
return true;
}
public function nextState(): CartState
{
return new CheckedOut();
}
}

Roots 120

---

# Pagina 122

class CheckedOut extends CartState

{
public function changesAllowed(): bool
{

return false;

public function nextState(): CartState
{

return new Paid();

class Paid extends CartState

{
public function changesAllowed(): bool
{
return false;
}
public function nextState(): CartState
{
return new Paid();
}
}

10. State Management in Aggregate Roots

121

---

# Pagina 123

class Failed extends CartState

{
public function changesAllowed(): bool
{
return false;
}
public function nextState(): CartState
{
return new Failed();
}
}

Some implementations are straightforward: a paid cart should never be
allowed to change anymore and neither should a checked out cart. But in
the pending state, we should keep track of the locked state as well;
likewise, the failed state needs to determine the next one based on this
locked state.

Let's model the locked state with a class as well and call it
CartLockState. It has two implementations: Locked and Unlocked with
the same methods as CartState:

abstract class CartLockState
{
abstract public function changesAllowed(): bool;

abstract public function nextState(): CartState;

---

# Pagina 124

class Locked extends CartLockState

{
public function changesAllowed(): bool
{

return false;

public function nextState(): CartState
{

return new Failed();

class Unlocked extends CartLockState

{
public function changesAllowed(): bool
{

return true;

public function nextState(): CartState
{

return new Pending();

10. State Management in Aggregate Roots

123

---

# Pagina 125

Next we combine CartState and CartLockState together: every
CartState will get an internal CartLockState as well:

abstract class CartState

{
public function __construct(
protected CartLockState $lockState
) {
}
M
}

Don't forget to change all existing nextState() implementations as well
because we now need to pass the lock state whenever creating a new
cart state.

Finally, we can use the lock state to determine what should happen in
Pending and Failed:

class Pending extends CartState

{
public function changesAllowed(): bool
{
return $this+lockState-+changesAllowed();
}
VE

---

# Pagina 126

class Failed extends CartState

{
Mv
public function nextState(): CartState
{
return $this>lockState->nextState();
}
}

We're not done yet, though. Let's go back to our aggregate root to glue
everything together:

class CartAggregateRoot extends AggregateRoot

{
private CartState $state;
public function __construct()
{
$this+>state = new Pending(new Unlocked());
}
public function applyLock(CartLocked $event): void
{
// We should mark our current state as Locked
$this>state = $this>state+Llocked();
}
}

10. State Management in Aggregate Roots

125

---

# Pagina 127

Our initial state will be Pending and Unlocked. Whenever we apply the
CartLocked event, we update the current state and change its lock state
to Locked. In order to do so, we've added one more method to CartState
as a way to toggle the locked state:

abstract class CartState

{
775
public function locked(): self
{
$clone = clone $this;
$clone+>LlockState = new Locked();
return $clone;
}
}
TESTING

The state flow in aggregate roots is one of the most crucial parts of your
application and should be tested thoroughly. Whether we use state
enums or apply the state pattern, it's still the aggregate root that requires
most testing; implementing states is merely a small implementation detail.

So either way, you'd write normal aggregate root tests like we've seen
before; and test which events are triggered and which not, based on the
aggregate root's state.

You can imagine how this indirect approach to testing states isn't always
ideal. We'll come back to states in the chapter after the next one and
discuss how to model and test dedicated state machines. But we need to
cover another topic first in order to understand state machines.

---

# Pagina 128

In these examples, I’ve only shown the relevant parts to understand how
states and the state pattern are used. If you want to see the full picture,
make sure to check out the demo application.

Whether you use simple enum-like statuses or state classes is up to you,
both have their own up or downsides. I'd definitely recommend starting
with the simpler approach and use an enum state and refactor when
needed.

In the next chapter, we'll continue to explore how we can simplify complex
aggregate roots by splitting them into several parts.

---

# Pagina 129

AGGREGATE PARTIALS

This chapter will focus on splitting an aggregate root into several smaller
pieces. At all times, we'll respect the rule to only have one entry point into
our aggregate — the aggregate root — but we'll allow an aggregate to be
split internally into different parts. Those parts are called aggregate
entities or aggregate partials. Please note that, in the latest version of
the event sourcing package, we've decided to use the name “aggregate
partials” in order to avoid confusion with entities in DDD.

Sooner or later, you'll notice that aggregate roots start to grow, even
when state management is moved to separate classes. The reality is that
many business processes are complex and require us to write more than
a few lines of code. Even within the same aggregate (a cart for example)
there's already the potential for it to grow larger than you'd want.

Aggregate partials help solve this problem by moving away parts of an
aggregate root to dedicated classes. So what exactly can be extracted
away? The good news is that you can always make these decisions later
in the development process. It's extremely easy to refactor an aggregate
root to partials, even when the project is already in production.

---

# Pagina 130

As an example, we're going to make a dedicated partial class that
manages cart items. It would look something like this:

namespace Spatie\Shop\Cart\Partials;

use Spatie\EventSourcing\AggregateRoots\AggregatePartial;

class CartItems extends AggregatePartial

{
private array $cartItems = [];
public function isEmpty(): bool
{
return count($this>cartItems) = 0;
}
}

The power of partials is that they work almost exactly the same way as
aggregate roots: they can record and apply events and build their internal
state from reconstituted events.

---

# Pagina 131

This means that we can move all item-related code from our
CartAggregateRoot to our newly created CartItems class:

class CartItems extends AggregatePartial
{
MI ca

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
$this+>recordThat(new CartItemAdded(
cartItemUvid: $cartItemUvid,
productUuid: $product—uuid,
amount: $amount,

));

return $this;

protected function applyCartItemAdded(
CartItemAdded $cartItemAdded
): void {
$this+>cartItems[$cartItemAdded->cartItemUvid] = null;

---

# Pagina 132

public function removelItem(
CartItem $cartItem
): self {
$exists = array_key_exists(
$cartItem—uuid,
$this>cartItems,
DE

if (! $exists) {
throw new UnknownCartItem();

$this>recordThat(new CartItemRemoved(
cartUuid: $this>aggregateRootUuid(),
cartItemUvid: $cartItem—uuid,

));

return $this;

protected function applyCartItemRemoved(
CartItemRemoved $cartItemRemoved

): void {
unset($this+>cartItems[$cartItemRemoved>cartItemUvid]);

Let's note a few things:

* $thisrecordThat() is available, just like on aggregate roots;

e apply methods also work just like aggregate roots; and finally

e since a partial is linked to an aggregate root (the aggregate root is
passed to the partial when constructing it), it can access its UUID using
$this-aggregateRootUuid().

---

# Pagina 133

Next we need to change our aggregate root. Since it is still the entry point
for all code living outside the aggregate, we'll need to provide the
addItem() and removeltem() methods on it as well, but they will do
nothing more than to use the underlying CartItems partial instead:

class CartAggregateRoot extends AggregateRoot
{

protected CartItems $cartItems;

public function __construct()

{

$this+>cartItems = new CartItems($this);

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
if (! $this>state-+changesAlLlowed()) {
throw new CartCannotBeChanged();

$this>cartItems>addItem(
$cartItemUuid,
$product,
$amount,

DE

return $this;

---

# Pagina 134

public function removelItem(
CartItem $cartItem
): self {
if (! $this->state-+>changesAlLlowed()) {
throw new CartCannotBeChanged();

$this>cartItems>removelItem($cartItem);

return $this;

Ml

Again, let's make a few observations:

e the $cartItems variable needs to be protected in order for the package
to be able to access it;

e for this example, we're keeping state checks in our aggregate root.
You're allowed to create a dedicated state for individual partials as well
if needed.

---

# Pagina 135

The final piece of the puzzle is exposing state between partials and
aggregate roots. As we've discussed before, it's not desirable to expose
an aggregate root's state to the outside, but it’s perfectly fine to use it
within its own internal aggregate. Unfortunately, PHP has no way of
enforcing “friend classes” that can, for example, access protected
properties or methods. That means that we'll need to provide public
getters in order to read state between an aggregate root and its partials.
We've already added such a method called isEmpty() on CartItems, and
can use it in our aggregate root like so:

class CartAggregateRoot extends AggregateRoot

{
Wo
public function checkout(
CartCheckoutData $cartCheckoutData
): self {
if ($this>cartItems>isEmpty()) {
throw new CartIsEmpty();
}
Ww
}
}

If you want to pass state the other way around (from the aggregate root
to a partial) you could either add getters on the aggregate root and
remember to only use them internally, or you can pass an aggregate’s
state to its partials every time you're calling one of the partial methods.
Personally, | prefer the second approach so that we can avoid public
getters from being abused.

---

# Pagina 136

TESTING

Since aggregate partials are an internal implementation detail of the
aggregate, your aggregate root tests will keep working just like before.
You can still fake the aggregate root and observe recorded events like
you're used to. This makes refactoring to partials extremely simple since
you don't need to change any tests.

/*x* @test x/
public function can_add_item()
{
CartAggregateRoot :: fake(self :: CART_UUID)
given([
$this>cartInitializedFactory—create(),
1)
—when(function (CartAggregateRoot $cartAggregateRoot) {
$cartAggregateRoot>addItem(
self :: CART_ITEM_UUID,
$this—product,
1
);
})
+assertRecorded([
$this>cartItemAddedFactory—create(),
IDE

---

# Pagina 137

It's also possible to test partials in isolation by using
AggregatePartial::fake(). By doing so, you don't need to worry about
setting up a real aggregate root and can use the partial as-is.

class CartItemsTest extends TestCase

{
private const CART_ITEM_UUID = 'cart-item-uuid';
/*x* @test x/
public function test_is_empty()
{
$cartItems = CartItems:: fake();
$this>assertTrue($cartItems->isEmpty());
$product = ProductFactory ::new()—create();
$cartItems>addItem(
self ::CART_ITEM_UVID,
$product,
1
DE
$this+assertFalse($cartItems->isEmpty());
}
}

Faking partials can be useful if there are lots of little details within a
partial's flow that would take lots of setup work if you'd test them on the
aggregate root level. You'll still have to test the correct use of partials
from the aggregate root’s perspective though.

---

# Pagina 138

Partials are a useful technique in keeping aggregates maintainable. The
way events are applied on them can reduce lots of boilerplate code,
especially if you're using commands, which we'll cover soon. Remember
that you shouldn't overcomplicate your design upfront. It’s super simple to
refactor an aggregate root to several partials throughout the project.
Because we have such a simple and versatile solution, it allows our code
to grow together with the project over time, while keeping it all
maintainable.

Let's once more stress that partials are nothing more than a way of
structuring code in order to keep it maintainable. You could also use
traits, entities and value objects or standalone classes to keep your
aggregate roots small. What I’ve found useful with partials is that they are
also event-driven by design, making them easy to understand in an
event-driven context.

---

# Pagina 139

STATE MACHINES WITH AGGREGATE PARTIALS

We will bring the knowledge of the previous two chapters together and
use aggregate partials to build a state machine. While the state pattern is
useful in many scenarios, you might not like how it spreads state-related
logic across several classes. Now that we know how partials work, we
can create one dedicated to managing an aggregate's state instead.

We start by making a CartStateMachine; this is an partial class:

class CartStateMachine extends AggregatePartial
{
private CartStatus $cartStatus;

private CartLockStatus $lockStatus;
public function __construct(AggregateRoot $aggregateRoot)
{

parent ::__construct($aggregateRoot);

$thiscartStatus = CartStatus:: pending;
$thisLlockStatus = CartLockStatus:: unlocked;

---

# Pagina 140

Internally we keep track of the two relevant states we identified
previously: CartStatus and CartLockState; this time they are simple
enums again, since all functionality will be handled by our state machine:

enum CartStatus {
case pending;
case checkedOut;
case failed;
case paid;

enum CartLockStatus {
case locked;
case unlocked;

---

# Pagina 141

Next, we need a mechanism to move the state forward. When we used
the state pattern, we had a nextState() method on each state class. By

using partials, however, we can listen to aggregate events to change the
state:

class CartStateMachine extends AggregatePartial

{

M

public function applyCheckout(CartCheckedOut $event): void

{
$this+cartStatus = CartStatus::checked0ut;

public function applyLock(CartLocked $event): void

{
$this>lockStatus = CartLockStatus::locked;

public function applyUnlock(CartUnLocked $event): void

{
$this>lockStatus = CartLockStatus:: Locked;

public function applyFail(CartFailed $event): void
{
$thisocartStatus = $this>isLocked()
? CartStatus::failed()
: CartStatus::pending();

---

# Pagina 142

Next, we need some methods to read state from our state machine and
they look like this:

class CartStateMachine extends AggregatePartial

{
VUE
public function changesAllowed(): bool
{
return $thiscartState == CartState:: pending
&& $this+>lockState == CartLockState :: unlocked;
}
public function isLocked(): bool
{
return $this+>lockState == CartLockState:: locked;
}
public function canFail(): bool
{
return $thiscartState == CartState::checkedQ0ut;
}
}

12. State Machines with Aggregate Partials

141

---

# Pagina 143

And finally, we hook everything up in our aggregate root:

class CartAggregateRoot extends AggregateRoot

{

protected CartStateMachine $state;

public function _ construct()

{
$this>state = new CartStateMachine($this);

MI cs

public function checkout(/* .. x/): self
{
if (! $this->state+changesAlLowed()) {
throw new CartCannotBeChanged();

MI cs

public function removeItem(/* .. x/): self

{
if (! $this->state+changesAlLlowed()) {
throw new CartCannotBeChanged();

MI cs

12. State Machines with Aggregate Partials

142

---

# Pagina 144

public function addItem(/* .. x/): self
{
if (! $this>state-+>changesAlLlowed()) {
throw new CartCannotBeChanged();

MW

public function lock(): self

{
if ($thiststateisLocked()) {
throw new CartCannotBeLocked();
}
1]
}

public function unlock(): self

{
if (! $thissstateisLocked()) {
throw new CartCannotBeUnlocked();
}
1]
}

public function fail(): self

{
if (! $thiststateScanFail()) {
throw new CartCannotFail();
}
1]
}

12. State Machines with Aggregate Partials

143

---

# Pagina 145

We haven't done anything new compared to using the state pattern, but
using a partial as a state machine has some advantages:

* it's conceptually easier to understand since everything related to states
is kept in the same class;

* it's easier to test without dependencies; and

e it moves all state logic away from the aggregate root while still being
able to listen to events.

---

# Pagina 146

TESTING

As mentioned before: testing state machines in isolation is very simple.
You often have to test many state combinations, but each test will be only
two or three lines of code. Here are a few examples:

/*x* @test x/
public function changes_allowed_when_created()

{
$state = CartStateMachine:: fake();

$this+>assertTrue($state-changesAllowed());

/*x* @test x/
public function changes_not_allowed_when_checked_out()

{
$state = CartStateMachine:: fake();

$state-applyCheckout(
CartCheckedOutFactory :: new()—create()

DE

$this>assertFalse($state+>changesAllowed());

---

# Pagina 147

/*x* @test x/
public function failed_cart_that_is_locked_stays_failed()
{

$state = CartStateMachine:: fake();
$stateapplyLock(CartLockedFactory ::new()—create());
$state->applyFail(CartFailedFactory::new()>create());
$this>assertTrue($state->isFailed());

/*x* @test x/

public function
failed_cart_that_is_unlocked_transitions_back_to_pending()

{
$state = CartStateMachine:: fake();
$state->applyFail(CartFailedFactory::new()create());
$this>assertTrue($state-isPending());

}

Testing the state flow in isolation is very powerful. It's easy to cover all
possible scenarios and be sure your state machine works as intended
when it comes to state management. Remember that you'll also have to
test correct usage of your state machine within your aggregate root using
aggregate fakes, but you don't have to test all transition functionality on
the aggregate anymore - that's already handled by the state’s unit test.

We've now seen three ways to dealing with state: using a status enum,
using the state pattern or modelling an aggregate partial as a state
machine. | deliberately wanted to share all three with you since different
problems require different solutions.

---

# Pagina 148

Keep in mind that state management is one of the most crucial parts of
your application, so you should carefully think about which solution fits
your project's needs the best. You can, of course, switch strategies
between aggregates since there's no rule saying you should apply the
same pattern everywhere.

What's more, you'll always be able to switch between state management
strategies later if required easily. Since aggregate roots are reconstituted
on the fly and because their state lives in memory, you don’t have to
worry about a migration path when switching from the enum approach to,
for example, partials.

This in-memory flexibility is actually one of the benefits you'll come to
love with event sourcing.

---

# Pagina 149

THE COMMAND BUS

Up until this point, we have avoided a well-known paradigm in event-
driven systems. The reason is that we simply didn’t have a need for it,
mostly because all chapters up until now assumed we're working in a
single application with a linear program flow. In this chapter we'll look at
what we've missed - both the benefits that brings and also the added
difficulties. We're going to discuss commands and command handlers.

LUO

In a way, we've already used a concept similar to commands and handlers
since the beginning of this book - we called them “actions”. Both
commands and handlers have the same goals:

e to move business functionality away from entry points like controllers
or CLI commands; and
e visualise the intent of our code.

An action essentially encapsulates everything that’s needed for
something to happen in the application. From the outside — controllers or
CLI applications — we're not interested in how an action is performed,
rather we just want it to happen and return the correct result. As an
example, it's easier to say “add an item to a cart” instead of “retrieve the
cart aggregate root, add an item to it, persist it and then retrieve the
projected results”.

---

# Pagina 150

Commands serve the same purpose, but they differ to actions in that the
command and its handler are split into separate classes. Just like events,
commands are simple data objects, while their handler knows how to deal
with them. To map a command to its handler, there's a command bus in
between, just like the event bus.

Why the added complexity? This indirect approach offers the same
advantages as with events and an event bus: it splits our system in more
loosely coupled components that are easier to scale. Of course, your
project might not need this additional flexibility, which is why | waited to
bring it up until now. It's entirely possible that you'll never need a
command bus that, for example, can handle commands asynchronously
or dispatch them to other servers if you're building a distributed system.

---

# Pagina 151

Before further discussing the benefits and difficulties of a command bus,
let's see what it looks like in practice. Here's a command that adds an item
to a cart:

namespace Spatie\Shop\Cart\Commands;
use Spatie\Shop\Support\EventSourcing\Attributes\AggregateUuid;
use Spatie\Shop\Support\EventSourcing\Attributes\HandledBy;

use Spatie\Shop\Support\EventSourcing\Commands\Command;

#H HandledBy(CartAggregateRoot::class)]
class AddCartItem implements Command

{
public function __construct(
HAggregateUvid] public string $cartUuid,
public string $cartItemUuid,
public Product $product,
public int $amount,
) {
}
}

Note that you can checkout the command-bus branch of the demo app to
see it implemented for the cart aggregate.

You might have noticed that commands can be mapped automatically to
an aggregate root using attributes. This essentially makes the aggregate
method the command handler. This implementation was inspired by Axon,
a popular event sourcing framework in the Java world. It's a shortcut for
not having to manually write lots of handlers that always do the same
thing: retrieving an aggregate, calling a method and persisting the
changes.

---

# Pagina 152

Behind the scenes this command will be mapped to the
CartAggregateRoot, using the $cartUuid as the identifier. It will search for
a method on the aggregate root that handles this command based on its

type.

---

# Pagina 153

Here we arrived at an important advantage of using a command bus.
Commands also work with aggregate partials, which means that we don't
need a manual mapping between the aggregate root methods and the
partial methods anymore. Remember how we provided “proxy methods”
on the aggregate root in the previous chapter? They looked like this:

class CartAggregateRoot extends AggregateRoot
{

protected CartItems $cartItems;

Mv

public function addItem(
string $cartItemUuid,
Product $product,
int $amount
): self {
Ul i
$this>cartItems>addItem(
$cartItemUuid,
$product,
$amount,

DE

return $this;

public function removelItem(
CartItem $cartItem

): self {
VAS

$this>cartItems>removeltem($cartItem) ;

return $this;

---

# Pagina 154

The command bus provided with the shop package is smart enough to
know that commands should also be passed to aggregate partials,
meaning we don’t need to provide those proxy methods anymore. Our
CartItems partial would look like this:

class CartItems extends AggregatePartial

{
VA
public function addItem(
AddCartItem $addCartItem
): self {
VA
}
public function removelItem(
RemoveCartItem $removeCartItem
): self {
VA
}
}

And CartAggregateRoot wouldn't need those additem() and

removeltem() anymore.

---

# Pagina 155

Whenever a command is dispatched, the command bus will automatically
resolve the correct handler method based on its attributes and the type
hint in the aggregate root (or one of its partials). So dispatching a
command becomes as trivial as this:

class CartController

{
public function addCartItem(
Request $request,
CommandBus $commandBus
): void {
$commandBus-+dispatch(new AddCartItem(
cartUuid: /* .. x/,
cartItemUuid: /* .. x/,
product: /* .. x/,
amount: /* .. */,
));
}
}

With the basics out of the way, there are a few more things we need to
discuss.

First, there's always a one-to-one mapping between commands and their
handlers. That's because a handler is allowed to return a result to indicate
that the command was successfully handled or not. However, working
with event-sourced aggregate roots as command handlers makes this a
little more difficult since aggregate roots themselves shouldn't return

---

# Pagina 156

anything. For example, we won't be able to directly return a result like a
projection; but we can throw exceptions to indicate that something went
wrong. You already know about the indirect character of an event-driven
design, so you know there are both benefits and downsides.

In practice, this means we'll have to resolve the expected result after
running a command manually:

class CartController
{
public function pay(
Request $request,
CommandBus $commandBus
): void {
$paymentUuid = PaymentUuid::make();

$commandBusdispatch(new PayCart(
cartUuid: /* .. */,
paymentUuid: $paymentUuid,

;

$payment = Payment:: find($paymentUuid) ;

Also, keep in mind that side effects of commands can be queued (like
projections or reactors, for example). That means we might not be able to
immediately return a result like with did in the example above. For
example, imagine that creating a payment involves communication with
an external payment provider. This might take a couple of seconds,
maybe even minutes.

---

# Pagina 157

Solving these kinds of issues require us to build our frontend with an
async mindset. A somewhat naive solution could be to wait in the
controller before returning:

class CartController
{
public function pay(
Request $request,
CommandBus $commandBus
): void {
$paymentUuid = PaymentUuid:: make();

$commandBus-dispatch(new PayCart(/* .. */));

while (! $payment = Payment::find($paymentUuid)) {
continue;

return $payment;

Though you could argue that this is a rather sketchy solution: what if the
external payment provider is currently unavailable? Will we simply wait for
a timeout error? That’s not a user-friendly solution. The better solution, in
this case, will depend on the business requirements, but most likely will
involve one of two things:

e client-side polling combined with a user-friendly loading screen until
the payment is processed; or

e using a form of async communication like email to let the client know
their payment is ready and can be paid.

---

# Pagina 158

You can see how there isn't a “technically correct” answer to these
questions, as all will depend on the business requirements. However, we
do know that our controller shouldn't wait to return a result. Instead, we'll
return the payment uuid so that the frontend can decide what to do with
it:

class CartController
{
public function pay(
Request $request,
CommandBus $commandBus
): void {
$paymentUuid = PaymentUuid:: make();

$commandBus-+dispatch(new PayCart(/* .. */));

return $paymentUuid;

Another detail worth noting is that commands should always have a
handler. If a command goes unhandled, we'll throw an exception. This is a
safety measure for programmers, as the indirect flow of these kinds of
systems might make it difficult to spot whether a command is actually
handled or not.

With the basics out of the way, there are some more things to tell about
using command buses. First, there’s always a one-to-one mapping
between commands and their handlers. That’s because a handler is
allowed to return a result to indicate that the command was handled or
not. If we're working with event-sourced aggregate roots, we won't be

---

# Pagina 159

able to return a result like a projection directly; but we can throw
exceptions to indicate that something went wrong.

Next, command busses also support middleware. Middleware allows us
to hook into the command bus flow and add all kind of functionality. For
example, you could log every command that's dispatched. Such a
middleware would look something like this:

use Spatie\EventSourcing\Commands\Middleware;

class LogMiddleware implements Middleware
{
public function handle(
object $command,
Closure $next
): mixed {

$commandClass = $command::class;

\Log::info("Command {$commandClass} was dispatched.");

return $next($command);

---

# Pagina 160

Adding a middleware to the command bus should be done when
registering it in the dependency container:

class AppServiceProvider extends ServiceProvider

{
Wo
public function register(): void
{
$thisapp—singleton(CommandBus::class, function () {
$commandBus = new CommandBus();
$commandBus—middleware(new LogMiddleware());
return $commandBus;
3);
}
}

Another, more complex middleware is provided by the event sourcing
package: the RetryMiddleware. This one will retry any failed command a
given amount of times before permanently failing it. This is especially
useful if there's a high chance of concurrent requests happening to the
same aggregate root instance.

Imagine that our cart could be altered by multiple people at the same
time. We need to make sure that operations on our cart aggregate root
are performed in sync, otherwise, our chronological event log might
become corrupted. So what happens if two people want to make a
change to this aggregate root at the same time?

---

# Pagina 161

Well, one of the commands will fail because the package guards against
these kinds of race conditions. But now what? You probably want to retry
the failed command because chances are high it’ll succeed, even with the
changes made to the aggregate by the previous command. So we want to
re-retrieve the aggregate root (to have the most up-to-date version) and
dispatch the failed command once more.

This is what the RetryMiddleware does for you behind the scenes. It's a
very simple approach to handling concurrency conflicts, but in many
cases also effective.

TESTING

Just like events, commands themselves shouldn't be tested if they only
contain data. Handlers of course should, and having a command bus
allows some tests to be simplified.

Imagine a complex process that consists of several commands. You
would test each command handler individually, but you’d also want to
know whether all commands are triggered in the right order. With the
command bus, you have one central place where all commands arrive,
and thus a place where you can assert which commands were triggered
and which were not.

---

# Pagina 162

You could, for example, have a testing command bus that not only
dispatches them but also keeps a log of all the commands that passed in
order. You could read that log (it could be an array of command names)
and make assertions based on it.

public function test_complex_process
{

$this—-commandBusdispatch(new StartProcess(/* .. */));

$thisassertEquals(
[
StartProcess::class,
SubCommandA::class,
SubCommandB:: class,
SubCommandC :: class,
EndProcess::class,
Io
$this-+>commandBus+getLog(),
dl;

It is possible that command buses are overkill for your project. If you're
working in a monolithic project, there's little added value to gain. Also,
keep in mind that there's a cost to using commands: there are more
classes and more indirectness. For some projects, this cost is warranted,
but not for all.

---

# Pagina 163

CQRS

We've arrived at the chapter where we're going to discuss this peculiar
term many have probably heard of: CQRS. CQRS stands for command-
query responsibility segregation. It's a term that many think of as very
complex, but we've actually been doing CQRS all along throughout this
book.

Greg Young first came up with the term CQRS and has often said that you
can't do event sourcing without it (https://www.youtube.com/watch?
v=JHGkaShoyNs). More precisely, in fact, he says that you can do CQRS
without event sourcing, but not the other way around.

Let's look at its name for a moment, “command-query responsibility
segregation”. In other words: CQRS is about segregating (or separating)
the responsibilities of commands and queries into two. We've seen that
commands and actions are all about making changes to the system, while
projections and event queries are about presenting data from the system
to users. The “command” part of CQRS refers to the write side of our
application - the code that makes decisions and persists data; while the
“query” part refers to the read side - the code that interprets data and
state in ways that makes it accessible to the user. Here's Fowler’s
definition:

At its heart is the notion that you can use a different model to update
information than the model you use to read information.

---

# Pagina 164

| find that using terms like “reading” and “writing” very much clarify what
the pattern is about: separating code that writes data from code that
reads data. CQRS claims there are benefits for doing so, so let's take a
closer look.

Considering everything we've discussed in this book up until now shows
that Greg is right: you cannot create an event-sourced application without
CQRS; separating writes (storing events) from reads (projections) is one
of the core principles of an event-driven system.

And while there's no choice about using CQRS or not in event-driven
systems, it's good to know the advantages it offers. Let's compare CQRS
to how Laravel models work: a model represents data from a database
and also exposes a rich query builder API. Many Laravel developers will
go one step further though and add affordance methods on models to
make them easier to work with: $cart+>checkout(/* .. x/) or $cart-
>addItem(/* .. */). While such an approach might work in small projects,
it could quickly get out of hand. Model classes could:

e grow to hundreds of lines of code;

e combine both read and write operations;

e lead to complex relations and side effects between them, and

e result in performance issues because of nested relations, and more.

| began to appreciate the power of CQRS when | understood that there
shouldn't be a one-to-one mapping between the write model and the
read model. On the write side, we have events that originate from one
aggregate root, for example the events related to the cart; but we can
have several different projections of those cart events, as well as
projections spanning several different aggregates.

---

# Pagina 165

We already know about one projection: a table that keeps track of the
cart and its items so that customers can see their cart via a web
interface. But what if we also need an admin panel showing reports about
how many carts were checked out per day, together with their total
value? Should we aggregate all existing carts at runtime into a data set?
No: we can make a new CartAdminReport projection or use an event
query and replay all previous events on it.

What if you needed a very performant search index on all your products?
An integration with, for example, Algolia or ElasticSearch could be
another projection, especially for that goal. Such a projection doesn't live
in your database, but still, it's one interpretation of the event stream and
one read-model amongst many.

The best part is that everything that you want to add to the read side can
be done without any breaking changes: the events that are the source of

truth of our application have been stored all along. We're only making new
interpretations of those events after the fact.

Another question that developers often struggle with is whether the write
side is allowed to use data from the read side to make decisions on. For
example: can the cart aggregate root use a projection to determine
whether an operation is allowed or not?

As we've seen, the power of aggregate roots lies in that its internal state
is reconstituted from events at runtime. But there can be cases where it
feels like you're just copying the same data structure you already had as a
read-model in order to build an aggregate root's internal state.

---

# Pagina 166

Some people claim that using read-models in the write side is never
allowed. I'd say the answer is a little more nuanced, though. For example:
if your projections are always a synchronous operation after events are
dispatched, you know for sure that read-models can’t contain outdated
information. Synchronous projections aren’t always possible though, but
even then, there might be cases where it’s better to deal with some
inconsistency issues instead of trying to keep track of all state internally
in the write side.

Greg Young says the same, by the way: there are cases where querying
the read side from the write side is simply much easier; it doesn’t make
sense to get hung up on it if you know what you're doing.

It's questions like these that scare developers from using CQRS and event
sourcing. They fear the big list of rules that comes with the pattern, a list
that originated in large projects for specific use cases. Mind you: this list
of rules is very useful in many cases, but you should carefully determine
which should be used where and not just blindly follow them. Ross Tuck
has written a great post on common misconceptions about commands
and command buses on rosstuck.com, in his conclusion, he says:

But remember, the point isn’t to cargo-cult [...], it’s to understand the
constraints and decisions that lead to [a] tactical choice.

| hope you're as excited as | am at this point: everything we've discussed
about event sourcing has led us to discover that we’ve been doing CQRS
all along and that it’s an incredibly powerful and flexible way to structure
our code.

---

# Pagina 167

Of course, as with everything, CQRS isn't the solution to all problems.
We've established this idea in the very beginning of this book as well:
event sourcing isn't for all projects. But when you're dealing with a project
that's large enough, with enough complex process flows, it's a life
changer to be able to have these kinds of patterns to help guide you.

---

# Pagina 168

CHAPTER 15

SAGAS

Back in chapter 9, we discussed the concept of reactors to manage the

program flow. | mentioned that reactors can be used to create so-called

sagas or complex process flows. This chapter will be dedicated to such

flows.

Let's start by looking at the order part of our event diagram. You can see

everything related to an order is triggered automatically via reactors.

15. Sagas

CartToOrder
Reactor Create
Order

OrderPayment

PaidReactor Complete

Order

Cancel
OrderPayment Order
FailedReactor

167

---

# Pagina 169

Yet, there's still something missing in this diagram: what should happen
when an order completes? We should actually do two things: generate an
invoice PDF and send it via mail to the customer.

Since we can't send a mail before the PDF is generated, this process
should be treated as “a whole”. That poses an interesting question
though: what if PDF generation is done asynchronously? Maybe there's
even a dedicated service, independent of our main program. While
“generating a PDF” and “sending a mail” is a single process, it turns out
that this process itself is divided into several smaller pieces.

This is the kind of problem a saga aims to solve.

---

# Pagina 170

We'll start by adding an OrderCompletedReactor, this is the reactor that
will oversee the process as a whole.

\
\
\
N

15. Sagas

169

---

# Pagina 171

What this reactor should do is issue two commands: first create a PDF,
next send the mail. In our diagram, it would look something like this:

OrderInvoice

CreateOrder Coeated

Invoice

OrderCompleted |
Reactor

Mail OrderMail

Sent
LI

Maybe you can already see where we're going with this: our reactor will
listen, not only to the OrderCompleted event, but also to the

| SendOrder

OrderInvoiceCreated and OrderMailSent events: from the outside, these
events represent one process, so it's OK to handle them in the same
reactor.

---

# Pagina 172

Our reactor would look something like this:

class OrderCompletedReactor extends Reactor

{
public function onOrderCompleted(
OrderCompleted $event
): void {
$order = Order:: find($event—orderUuid);
(new Create0rderInvoice)($order);
}
public function onInvoiceCreated(
OrderInvoiceCreated $event
): void {
$order = Order:: find($event—orderUuid);
(new SendOrderMail)($order, $event—invoicePath);
}
public function onMailSent(
OrderMailSent $event
): void {
Log::info("Mail for order {$event—number} was sent.");
}
}

As you can see, the basic idea of sagas isn't new. We're just structuring
code a little differently. By doing so, we're getting a few advantages.

First, sagas can manage their internal state, just like aggregate roots. You
could listen for events, store some of their data as class variables and
make decisions based on that state later in the process.

---

# Pagina 173

Second, you could introduce a way of serializing sagas and persisting
them to disk. Imagine a process that could take days to complete and
that sometimes needs a decision to be made to move along. You could
attach a unique identifier to a saga and persist it so that you can retrieve
it at a later point in time.

Finally, sagas could handle rollback functionality if something goes wrong
somewhere in the process. If those errors are represented as events, you
could hook into them and, for example, issue some commands to reset
the database state back to where it was before the process started or
maybe notify the right person about the failure.

Remember that there are ways to solve our initial example without using
sagas: we could have a single reactor method that listens for the
OrderCompleted event, and that will generate a PDF and send a mail in
sequence. This solution is definitely enough if you're working in a
centralized codebase.

Sagas do have their place in complex applications, especially if you're
working in a distributed system where there's no other way but the
handle events asynchronously. They are a good solution for a specific set
of problems.

---

# Pagina 174

CHALLENGES
WITH EVENT
SOURCING

We've covered the basics and how to use
them in practice. Up till now, we've mainly
focused on the good parts of event
sourcing. We need to be realistic though:
event sourcing comes with a set of
challenges that don't exist in normal CRUD
applications. We get lots of value in return,
don't get me wrong, but we need to
rationally address those challenges and
find ways of dealing with them.

This part of the book is a collection of
standalone topics that you can refer to
whenever you're dealing with a specific
problem. The beauty is that almost all
problems with event sourcing are already
solved. You just need to know the right
solutions for them.

---

# Pagina 175

EVENT VERSIONING

One of the only certainties in software development is that most things
will change, and almost nothing is permanent. The same goes for an
event-sourced system. We've discovered that making changes to the
read side of our application is trivial; it's even one of the large benefits of
event-sourced systems. Making changes to the write side is another
story though.

| want to clarify something upfront: the problem of dealing with change in
an event-sourced system is already solved. In fact, there are many
solutions to deal with change and versioning, and it’s only a matter of
picking the right one for the right circumstances. It is true that dealing
with changes in an event sourced system is different compared to a
CRUD application. Different doesn’t mean better or worse though, and it’s
important to keep that in mind.

Some techniques in this chapter might seem counterintuitive if you're
coming at the problem from a CRUD perspective, but remember what we
gain from using event sourcing. Depending on the kind of project, event
sourcing delivers much more than it costs.

First, we'll set the scene to discover what kind of problems we might run
into.

---

# Pagina 176

Imagine your application has been in production for two years, and
suddenly a major change to the shopping cart is required. Now, consider
for example, that the new GDPR guidelines just came into effect, and all
customers that don’t have an account — in other words: guests who
checked out a cart — must give explicit permission that their data may be
used according to the privacy guidelines listed on the website.

In other words, we need to add an $agreedWithPrivacyPolicy property
on our CartChecked0ut event:

class CartCheckedOut extends ShouldBeStored

{
public function _ construct(
public string $cartUuid,
public Carbon $date,
public CustomerData $customerData,
public bool $agreedWithPrivacyPolicy,
) {
}
}

So we make the changes to our event, update the projectors and reactors
to understand those changes accordingly, but find our code will break.

The issue lies with all previously stored events: older serialized versions
of the CartCheckedOut class miss this $agreedWithPrivacyPolicy
property. Trying to unserialize older events (which happens when
reconstituting an aggregate root, for example) will fail because some data
is missing.

Approaching this problem with a CRUD mindset, we know that we can
use migrations as a solution. We could change the stored events in the
database using a script when deploying our code to production, and we're
on our way again.

---

# Pagina 177

But remember how we've always said that events are the only source of
truth. If we're going to change that truth for past events, there will be a
number of problems.

First, we can't trust our event log to be immutable anymore. Immutability
is a beautiful thing in event sourcing. The fact that events are immutable
and never changed is the cornerstone principle that allows us to make a
number of assumptions throughout our codebase. The fact that we can
throw away all our application state and trust it to be rebuilt from events
to the same result, is one such guarantee. Another one is that we can
incrementally add projections and know that they will be based on exactly
the same data as previous projections.

The second problem with changing stored events isn't obvious in smaller
projects but is a painful reality in distributed systems (we'll cover this
topic in depth soon). There could be numerous consumers listening for
the same event on different servers, and we don’t have direct control over
all of them. We can't just change previously recorded events and expect
all of those consumers to know about that change, let alone expect them
to handle that change correctly.

Finally, adding a single property is a relatively small change, but can you
imagine what kind of work would need to be done if it was more complex
than that? What would happen with properties being renamed or property
data stored in another format?

The bottom line is: the $agreedWithPrivacyPolicy property didn’t exist
before deploying this new feature, and we shouldn't fight that idea. The
old events will stay exactly as they were when originally dispatched.

Our original events still can’t be reconstituted, so how do we solve the
problem then?

---

# Pagina 178

We'll start with the simplest approach to deal with these kinds of
changes: versioning events. If we assign a version to our event classes,
and bump that version once we made changes to an event, we can use
that version number to transform old events to new ones on the fly. This
practice of transforming is also called upcasting: we're creating newer
versions of our old events in memory.

In practice this means that our CartCheckedout event would look like this
after adding $agreedWithPrivacyPolicy:

use Spatie\EventSourcing\Attributes\EventSerializer;
use Spatie\EventSourcing\Attributes\EventVersion;

al

EventVersion(2),

EventSerializer (CartCheckedOutSerializer ::class),
]
class CartCheckedOut extends ShouldBeStored

{
public function __construct(
public string $cartUuid,
public Carbon $date,
public CustomerData $customerData,
public bool $agreedWithPrivacyPolicy,
) {
}
}

By default, all events are stored with version number 1; you can override
that value by using the EventVersion attribute. If we change the version
to 2, all CartCheckedOut events dispatched after this changed will be
marked as version 2.

---

# Pagina 179

Marking an event with another version isn't enough though. The second
piece of the puzzle is to provide a custom serializer for this event, one
that knows how to deal with different versions. We can use the
EventSerializer attribute to configure it.

Such a serializer would look like this:

use Spatie\EventSourcing\EventSerializers\JsonEventSerializer;

class CartCheckedOutSerializer extends JsonEventSerializer
{
public function deserialize(
string $eventClass,
string $json,
int $version,
string $metadata = null
): CartCheckedOut {
$data = json_decode($json, true);

if ($version = 1) {
$datal'agreedWithPrivacyPolicy'] = false;

return new CartCheckedOut(... $data);

When deserializing an event - meaning converting it from JSON to an
actual class - we check the version that was stored with it. If in our case,
it’s version 1, we know it's an old payload and should manually provide a
conversion.

---

# Pagina 180

Upcasting can feel like we're supporting legacy code indefinitely and that
we have to write code to deal with that explicitly. Remember though, the
benefits we get from ensuring our events are the only source of truth:
they outweigh the maintenance cost associated with versioning.

A variation on upcasting is what Greg Young calls event negotiation. The
idea is that stored events can be represented as several versions,
depending on who's consuming them. This pattern becomes especially
useful when you're dealing with distributed systems and when there are
several event consumers that you don't directly control.

In practice it means that the CartCheckedout would be able to be
retrieved as version 1 and version 2. Imagine there's another service
listening to the events your system is emitting (the details of how those
events are emitted don't matter for now, you can assume there's some
kind of HTTP layer between those two services.) Now imagine we, the
producers of events, want our system to move forward, but don't want to
wait until all consumers have caught up.

We could provide a mechanism for consumers to specify which version of
events they are compatible with, and provide them the payload in the
correct format. This approach means that you'd need to be able to
convert events between all possible versions you're going to support. It's
definitely not an easy task.

You can feel we're venturing into the microservices world. You already
know that we won't cover microservices in detail, but we'll spend a
dedicated chapter on the general ideas. We'll leave event negotiation here
for what it is, but if you want to learn more about it, l'd recommend
reading Greg Young's book called “Versioning in an Event Sourced
System”.

---

# Pagina 181

There are some cases where you really need a way of converting old
events to new ones. If you can guarantee that all consumers of those
events are properly updated as well (projectors, reactors, event queries,
aggregate roots, etc.), you can consider this approach.

The advantage of migrated events is that you don't have to deal with
legacy code like with upcasting, but the downside is that you'll need a
way of migrating your events. Such migrations shouldn't be done with
SQL queries. After all, you not only need to update your events, but also
replay all related projectors, which can take a lot of time — hours, maybe
even days.

We'll need a way to automate our migration process and keep our original
application running while it's rebuilding its state with the new changes.
You can feel where we're going with this: migrating will be a multi-step
process.

First, we'll need to migrate the events themselves. I’ve already mentioned
the concept of event streams early in this book, and it's this mechanism
that we can use to our advantage. You can think of an event stream as a
collection of events that belong together. A common example are the
events related to an aggregate root: they form a stream based on the
aggregate’s UUID. We can use those streams to copy events from old
streams to new streams, transforming them along the way to their new
format. When all the work is done, we can remove the old stream and use
the new one. This technique is aptly named copy-replace.

Since a stream always represents a collection of events that belong
together, we should be able to remove a stream as a whole safely. For
example, you shouldn't be allowed to remove a CartItemAdded event from
a stream. That would result in an incorrect cart at the end, but you could
remove the stream as a whole, essentially acting as if the cart never
existed.

---

# Pagina 182

We start by marking old events as belonging to a stream called “v1”. If you
know at the start of your application that these kinds of migrations will
certainly happen in the future, it might be a good idea to tag all events
from the start. A stream tag is nothing more than a meta property on
every event, it's a category we can filter on.

Next, everything needs to be in place for our projectors to handle the new
type of events. If high availability is crucial in your system, or if you know
rebuilding will take more than a couple of minutes, you could provide a
separate version of projectors to deal with the new events and keep the
old ones for now as well.

When everything is in place, we can deploy our changes and nothing
actually alters. Production events are still tagged on the v1 stream for
now, and our old projectors still work as before.

Now it's time for the actual migration. As long as new events are coming
in the v1 stream, we'll keep running our migration script. This script will
take all events from the v1 stream, transform them to new events, and
dispatch them again on a new stream called v2. We must ensure that only
our newly added projectors handle events from this stream, and not the
existing reactors or projectors.

When our script has handled all events, we'll finally make the switch so
that new events are now dispatched on the v2 stream, and make sure
that all reactors and projectors now work with the v2 stream instead of
the old one.

In the end, we can delete the old events since they have been moved and
replayed, all while the old system was still running.

This is by no means an easy task to do and in fact, Greg Young even calls
it “the nuclear option of versioning”. It's a powerful pattern, but you need
a very good reason to even consider it. Also, note that the event-sourcing
package we're using doesn’t block you from doing this, but it also doesn't
provide a framework to help you with it. If you’re doing these kinds of

---

# Pagina 183

migrations, you'll have to write a migration script tailored to your needs.

With all of that being said, the most important thing to keep in mind is
that it’s better to prevent than to cure when it comes to event versioning.

Sometimes it’s better to create new events and new projectors instead of
trying to version or migrate events to new streams. If there are too many
changes between the old and new version of a specific event, it could be
an indicator that you're better off leaving the old events and their
handlers and start with a clean(er) slate.

Also, try to keep events small. It’s better to have several specific events
like ProductNameChanged and ProductedInventoryAdded instead of
ProductUpdated. The more ground covered by an event, the more likely
you'll have to deal with complex versioning problems in the future.

Finally, keep relevant data on events, even when it seems like that data

will never change. For example, shipping costs might always have a 6%
tax rate, but it’s still valuable to store that data with the event. Imagine if
that rule changed somewhere in the future and you were doing all tax
calculations in projectors themselves; you wouldn't be able to correctly
rebuild your state if the old tax rate should be applied to old orders and
the new rate to new ones.

---

# Pagina 184

A common pitfall you need to watch out for in those cases is that
projectors start to have time-specific conditions:

class CartProjector

{
public function onCheckedOut(CartCheckedOut $event): void
{
$shippingVatPercentage = $event—created_at > '2020-01-01'
? 0.12
: 0.06;
$totalShippingCost = $event>shippingCost
* $shippingVatPercentage;
Ul
}
}

You're going down a very deep rabbit hole if you start to do time-
sensitive projections. It would have been much easier to have avoided
this versioning problem altogether and store the VAT percentage with the
event:

class CartProjector
{
public function onCheckedOut(CartCheckedOut $event): void
{
$totalShippingCost = $event—shippingCost
* $eventshippingVatPercentage;

IT

---

# Pagina 185

Chances are you won't be able to avoid event versioning completely.
Keep calm and know about the tools available to tackle the problem. Like |
said at the start of this chapter: the problem of event versioning is
already solved. You just need to identify the right solution for your
specific situation.

---

# Pagina 186

SNAPSHOTTING

A problem you should rarely deal with (though worth discussing) is event
snapshotting. In some cases, aggregate roots become performance
bottlenecks because of the number of events they have to load in
memory. If the event stream associated with an aggregate root becomes
too large, your code might be slowed down by it.

| want to make clear upfront that snapshotting should be your last resort
when it comes to solving performance problems; there are other ways to
deal with these issues without relying on snapshots. In fact, those
solutions are probably always preferable, so let's cover them first.

To start, we should determine what “an excessive number of events” is
within the context of a single aggregate root. A few hundred events is
fine; if we're speaking of thousands, we should start to worry.

Next, we should design our aggregates in a way that they won't
accumulate an infinite amount of events over time. We should design
them so that they represent a finite process. A cart is the perfect
example: it's a process with a clear start and end; after it's checked out, it
won't grow any further.

---

# Pagina 187

Moreover, it’s reasonable to assume that a cart will never accumulate
more than a few hundred events during its life cycle, so we're safe to say
our cart won't give us any performance problems. If, on the other hand,
we're modelling a log of all carts as an aggregate root, things might get
ugly. Above all, this should be a warning sign to reconsider the
architecture of that part of your application. Also, keep in mind that
aggregate partials are still part of the aggregate and that splitting such
complex aggregate roots would face the same performance issues.

Finally, we should be wary not to do any expensive operations when
applying events and reconstituting the aggregate root. Bottlenecks could
go from expensive mathematical operations to handling I/O — which
should definitely be avoided at all costs in aggregate roots! Aim to move
those parts outside the aggregate root and only keep simple data in it.

If all else fails, there's still the option of snapshotting. The idea isn't
difficult: take a snapshot of an aggregate root's state and store it in the
database. The next time an aggregate root is retrieved, it’ll start from that
snapshot and only apply events that happened after the snapshot was
taken.

Snapshotting, and thus serializing an aggregate root, comes with the
same challenges as serializing an event (or any kind of class): you can’t
make changes to your current implementation without taking all
previously-stored versions into account. This results in problems like
aggregate root versioning, which can become complex over time. While
previously only our events were the source of truth, we now also need to
carefully think about making changes to our aggregate roots.

---

# Pagina 188

In all fairness, aggregate roots are a little less complex compared to
events when it comes to versioning: you could always throw away an old
snapshot, reconstitute the aggregate root from scratch and create a new
snapshot. This means you'd need a dedicated rebuild step during
deployments for snapshotted aggregate roots, which in turn adds a new
layer of complexity.

All that to say that snapshotting is rarely the solution to performance
problems. Still, for completeness sake, it's worth mentioning that it is an
option.

So with all those caveats and disclaimers, let's look at how to use
snapshots in practice. Taking a snapshot of an aggregate root is as easy
as calling one method on it:

$cartAggregateRoot = CartAggregateRoot::retrieve($cartUuid);

$cartAggregateRoot—snapshot();

When and where you're taking snapshots is up to you. You can make daily
snapshots of all aggregate roots as a cron job, or you could set up very
specific triggers for individual aggregate roots. Your strategy should be
guided by the project's needs.

---

# Pagina 189

There are two methods you can implement on your aggregate root to deal
with the versioning issue: getState() and useState():

class CartAggregateRoot extends AggregateRoot

{
protected function getState(): array
{
$class = new ReflectionClass($this);
return collect($class-getProperties())
—mapWithKeys(fn (ReflectionProperty $property) > [
$property—getName() > $this{$propertygetName()},
1)
>toArray();
}
protected function useState(array $state): void
{
foreach ($state as $key > $value) {
$this {$key} = $value;
}
}
}

By implementing these methods, you can make changes to the payload
when serializing and deserializing aggregate roots, just like we're used to
when versioning events.

To summarize: snapshots themselves aren't difficult to use, but rarely are
they the best solution for performance problems. It's good to know they
are available and how they work, but you'll rarely need them.

---

# Pagina 190

MICROSERVICES

Throughout this book, we've approach event sourcing mainly from a
single application's point of view. This is because the majestic monolith
approach is still the most popular within the PHP and Laravel community,
but also because microservices and distributed systems come with a
whole set of problems that are beyond the scope of this book.

Thanks to its indirect and decoupled characteristics though, event
sourcing is an excellent way of modelling microservices. Skipping the
topic altogether would mean missing out on experiencing the strength of
event sourcing within a distributed system, so we will spend one chapter
discussing some high-level ideas.

What makes event sourcing and microservices such a good match is that
both focus on being decoupled and scalable. A microservice architecture
consists of several standalone services, each living in their isolated
bubble, communicating with each other via messages . HTTP is a common
way of doing so). These services are small applications with their own
database, their own code (often using different languages between
them), and their own internal state.

Replace “HTTP messages” with “events”, and you start to see how both
paradigms perfectly fit together. Microservices often have a central
message bus that they use to send messages to, and receive
notifications from, each other. Exactly how we described our event bus.

---

# Pagina 191

Since communication between services happens over the wire (using
HTTP or any other kind of protocol), we'll need ways to serialize
messages, just like we need to serialize events to store them.

As well as that, event sourcing not only offers a way of indirect
communication, but it also provides a whole set of patterns for dealing
with managing state based on such communication.

You can see why the two are such a great match.

It's not all fun and games: microservices add a lot of challenges for
programmers and devops to deal with. In fact, many well-known software
architects like Eric Evans and Greg Young warn and talk about the
complexity of microservices.

Let's take one example to illustrate the kind of complexity you have to
deal with.

We'll use the product inventory system we've been using in the examples,
and we'll imagine we're Amazon for a moment. It’s impossible to have one
central place serving all Amazon's global traffic to manage inventory, so
we need to scale horizontally across the globe.

What happens when a user adds an item to a cart or checks it out, and
the product inventory must be updated? The inventory service closest by
will handle that request, but it also needs to be kept in sync with other
services. Remember: each node has its own database to ensure there's
no bottleneck. Now imagine another customer adding the same item at
exactly the same point in time but on another node. In reality, the item
was already sold and out of stock because of the purchase on node A,
but node B wasn't aware of those changes yet.

---

# Pagina 192

How will you deal with such conflicts? This problem is called the problem
of eventual consistency: if we decide to scale our system horizontally to
improve availability, it means we're paying the price with consistency.
Making sure everything is consistent at all times would mean introducing
a central service managing the only source of truth, and thus creating a
new bottleneck.

You either choose between availability or consistency - you can't have
both.

Greg Young describes a great way of dealing with this problem: he says
to embrace it and deal with the consequences instead of fighting it.

Let's look at the real world for a moment. Imagine there are two physical
shops using a shared warehouse, and two customers order the same
product at exactly the same time. How would such a problem be
resolved? Once the problem is detected by either store manager A or
store manager B, one customer's order is cancelled or delayed after the
fact.

Greg Young says that the key in dealing with eventual consistency isn't to
prevent it, but to be able to detect it in time, and to deal with it when it
occurs, just like we'd do in real life.

With event sourcing, we have a solution at hand: detect after the fact
whether two conflicting events occurred, and have a separate flow in
place for when that happens. If a conflict happens once a month, it's
probably not worth building an automated flow to handle it. If, on the
other hand, it happens 50 times every second, it's crucial to handle it
automatically. The great part is, event sourcing gives us all the building
blocks we need to be able to detect such conflicts, and to handle them
accordingly.

---

# Pagina 193

Let's continue with our example. There are two inventory nodes, each
with their own copy of the product inventory. When an ItemAdded event
comes into node A, it will be stored, and the customer will be told
everything is OK. At the same time, an ItemAdded event for the other
customer with the same product arrives at node B, which doesn't know
yet about the changes that happened in node A.

AddItem a _ 7.

AddItem S__ 2

---

# Pagina 194

Now, each recorded event is given a sequence number: 1, 2, 3, 4, ...
Whenever an event is recorded by a node, this sequence number
increases by one.

INI

ANI

18. Microservices

193

---

# Pagina 195

Both nodes sync events and their sequence numbers between each
other, but not exactly at the time the customer adds their item. Adding
items should be a quick action, syncing events can be handled as a
background task. When these two nodes sync their events though, they'll
notice a conflict in sequencing: there were two events, on separate
nodes, that didn't know about the full state of the other node when they
were recorded. This means there's a potential problem.

18. Microservices 194

---

# Pagina 196

If there's enough stock available to handle both events, then nothing
happens. The events are synced between the nodes and all is fine. If,
however, there is a mismatch that results in a negative amount of stock,
we probably should do something. We dispatch a new event to indicate
that a conflict happened, and have a separate handler for it. This event
could be called InsufficientInventoryAvailable, for example.

ItemAdded #1 |

/ Insufficient
7 / Inventory
se Available

ItemAdded #1

There would be a reactor listening for this event, and it would know how
to handle such a conflict. Maybe one user should receive a cancellation
mail, and maybe one order should be postponed; it all depends on what
the business expects.

You can imagine the complexity of dealing with these kinds of problems
in real-life applications. Luckily event sourcing is a great tool to help
support you in handling them. If you're interested in reading more about
microservices, | can recommend Matthias Noback's book called
“Microservices for Everyone”. We'll leave it at this though, since other
microservice topics are outside the scope of this book.

---

# Pagina 197

PARTIAL EVENT SOURCING

Throughout this book, we've always made the assumption that our whole
system is event-sourced, and we've never considered otherwise because
this book is about event sourcing, after all. Nevertheless, it's an important
issue to address: is event sourcing your whole project a good idea? What
are the alternatives?

Let's revisit our event flow diagram and add a few more sticky notes to
name our aggregates:

I
InventoryFor Product
Inver tony RemovedCartItem RemoveProduct Inventory
| Reactor Inventory Removed
InventoryFor Product
AddedCartItem Inventory
Reactor AddProduct Added

Inventory |

---

# Pagina 198

OrderFor
CartFailed
Reactor

19. Partial Event Sourcing 197

---

# Pagina 199

CartToOrder
Reactor CreateOrder

OrderPayment
PaidReactor Complete0rder

CreateOrder
Pdf

OrderCompleted
Reactor

SendOrder
Mail

FailedReactor
Cancel

Order

“aa |

19. Partial Event Sourcing 198

---

# Pagina 200

PaymentFor
OrderReactor

Create
Payment

Pay
Payment

Fail
Payment

Note that | removed the arrows between events and reactors for now
because they add more noise and aren't important in this chapter.

Have you considered what's missing from this diagram? There's at least
one important thing | can think about: a Product aggregate. Should that
aggregate use event sourcing as well?

The answer to that question will depend on the scope of your project and
its requirements. | was working on a project once where the client didn't
need all the benefits event sourcing gave when it came to products.
Knowing there's a significant overhead to event sourcing when it's not
actually necessary, we carefully considered alternatives.

Ideally, we'd want only part of our system to be event-sourced, and the
other part to be a simple CRUD.

19. Partial Event Sourcing 199

---

# Pagina 201

That poses an issue:

If products weren't event-sourced, but the inventory management and
the shopping cart are, what would replays of our system look like? What
happens if we throw away all cart-related projections and want to rebuild
them, but there's a cart item referring to an old product that has since
been deleted? How would we refer back to data that doesn’t exist
anymore in the CRUD part of our application?

The solution is actually right before us; it's the one rule we've been
repeating over and over again: events are the only source of truth.

If we want to use data from a non-event sourced part of our application,
we can't trust that data to exist forever. So we copy data from our CRUD
system to our event-sourced system using events. At first hand, this
might seem like a lot of data duplication: the CartItemAdded event now
not only contains a reference to the product, but also its name, price,
description and everything that might be relevant if a product were to be
removed in the future. Let's consider what we get in return though:

e we can use event sourcing only in parts of our application where it
makes sense;

e other parts where CRUD is sufficient don't need any overhead that
comes with event sourcing;

e both can be combined in a way that ensures our code will keep
working, even when we rebuild the event-sourced part.

---

# Pagina 202

Take a look at this diagram:

Inventory

Product
Cart

Payment
Order

Maybe you've already noticed the parallels, but we've essentially applied
a microservice mindset to what's actually a monolithic system. We can
see a clear boundary between the CRUD and event-sourced part, and the
only way of communication between them is by using events.

Thinking with a microservice mindset (even in a monolithic project) will be
an advantage in larger projects. Greg Young warns about the dangers of
trying to event source everything within a project: there's a significant
overhead that doesn't always offer enough benefits, and you need to be
careful about the added cost of using event sourcing. Projects that apply
event sourcing everywhere without giving it a second thought often fail
because of the unnecessary complexity. Greg says event sourcing isn't a
framework but rather a pattern you should apply only in those parts of
your system where it makes sense.

Sure, that means there's some additional overhead to managing the
communication between event-sourced and CRUD parts, but it's a price
worth paying to keep your system sustainable in the long run.

---

# Pagina 203

DEPLOYMENT STRATEGIES

A part of event sourcing that might seem daunting at first is dealing with
actually deploying code to production. We've already touched this topic a
little bit when discussing event versioning, but there are some more
things to be said.

First of all, event sourcing doesn't make everything more difficult when it
comes to deploying changes to production. In fact, some parts become
significantly easier.

Consider the write model for a moment. Everything that happens before
events are actually stored: commands or actions, aggregate roots and
their state management or reactors. All code in this layer (most likely
representing the better part of our business logic) can be changed and
deployed without any significant problems. So long as we're able to
interpret the original events, we can change logic about inner state
management in the aggregate root or rewire commands whatever way we
want.

On the other hand, making changes to events or projections do require
careful thought about a migration process.

---

# Pagina 204

Event sourcing makes it easier to reason about migrations because
there's such a clean boundary, and were always guaranteed that events
are the only source of truth. Compare that to the CRUD approach and
imagine there's an important change to the state flow. Chances are we'll
need to write actual database migrations because state is (in part)
determined by data stored in a CRUD model's table.

Still, there's no denying: when it comes to events or projections,
migrations can be quite a bit more difficult compared to CRUD. Consider a
system that's been running in production for several years, with millions of
events, and some projections have to be rebuilt from scratch. Such a
migration could potentially take hours, sometimes even days to finish.

Those cases require a more elaborate approach than simply putting your
application offline as long as migrations are running.

We've already discussed one robust solution before: using a copy-replace
strategy to rewrite events into a new stream with new projectors, while
keeping the application running. Another approach could be to spin up a
copy of the whole application, do all the migrations on that one, and send
new events to both “nodes” while the migration is in progress. You can
see why a microservice architecture might be useful here. If your
application is already built to be horizontally scalable, there's little to no
overhead in using such an approach.

Before considering those complex solutions though, maybe it’s already
good enough to carefully craft a migration path. If you know that a
projector's only interested in a specific set of events, you could filter them
before replaying. If the change only applies to events created in the last
year, you could throw away all projections for that period and replay only
the events within that year. By carefully thinking about what data to
migrate, you can significantly reduce the migration cost and time.

---

# Pagina 205

Frank de Jonge maintains EventSauce, a framework-agnostic event
sourcing library. He shares some interesting thoughts about rebuilding
projections on eventsauce.io:

Rebuilding projections is one of the more complicated subjects in event
sourcing. EventSauce takes an uncommon approach to tackle this
problem: it does not tackle the problem.

Generic rebuild tooling is very complex and imposes some additional
constraints. Even then, generic tooling will probably cover about 80% of
the use-cases.

Frank is giving the most valuable piece of advice when it comes to
dealing with change in event-sourced systems: don't look for a generic
solution because there isn't one. You'll save more time by carefully laying
out a migration path that fits your needs instead of being pushed into a
corner by a framework.

---

# Pagina 206

In practice, this could be as simple a script like this one. In it, we first
clean the projection tables, next retrieve the relevant events, and then
replay them on the projectors:

---

# Pagina 207

class CartReplay
{
public function __invoke(): void
{
DB::table((new CartItem())—getTable())—delete();
DB::table((new Cart())>getTable())+delete();

StoredEvent :: query()
whereIn('event', [
CartInitialized::class,
CartItemAdded::class,
CartItemRemoved::class,
CartCheckedOut::class,
CartFailed::class,
CartPaid::class,
ShippingCostsAdded::class,
ShippingCostsRemoved:: class,
CouponUsed:: class,
CouponRemoved::class,
1)
>orderBy('created_at')
—chunk(1000, function (Collection $data): void {
foreach ([
app(CartItemProjector:: class),
app(CartProjector::class),
] as $projector) {
$data->each(
fn (StoredEvent $storedEvent) >
$projector->apply($storedEvent)

});

20. Deployment Strategies

---

# Pagina 208

| find that such custom migration scripts aren't difficult to write and offer
you much more flexibility to do exactly what you want to, without any
overhead.

When it comes to deployment strategies with distributed systems, | once
again would recommend Matthias Noback's book “Microservices for
Everyone”. Taking a deep dive into this topic would be out of the scope of
this book, but Matthias has lots of good things to say about
microservices in general and uses them with an event-sourced
architecture.

My recommendation is to be wary not to over-engineer your deployment
process, as the easiest solution is, in many cases, the best.

---

# Pagina 209

NOTES ON EVENT STORMING

One of the key building blocks in learning about event sourcing and
building event-sourced systems was our event flow diagram. It
purposefully grew throughout this book. My goal was to mimic some of
the characteristics of real-world event storming: incremental discovery
over time.

There are some notes to be made about how we used event storming
though, and | want to spend this chapter sharing them.

We used event storming from a technical point of view: we already knew
what solution we were working towards and what kind of architecture and
patterns we'd use.

The original goal of event storming is to not think about technical
implementations, but only about the business processes. Ideally, you'd
gather with all stakeholders in a room and spend a day or several
mapping out everything that's relevant to the business and its
stakeholders.

It wasn't the intention of Alberto Brandolini, the inventor of event
storming, to have so many similarities between his diagrams and event-
sourced systems; that just happened to be a side effect of “thinking with
events”.

---

# Pagina 210

If you're doing a real event storming workshop with a client, it would be
my recommendation to keep this goal in mind: what matters is
discovering how a process works - not how to implement solutions
technically.

Throughout this book, we've used event storming in another way than
Alberto meant it for. He said though, that there are very few rules to what
he calls “the event storming game”, so I’m confident in having used it in a
way that worked for us.

In fact, l'd say both techniques have their value: mapping business
processes with all stakeholders, as well as using sticky notes to model
system architecture.

Another difference you'll note with the traditional event storming
approach is the fact that our diagrams were much more vertically focused
instead of horizontally. This might seem like a minor detail, but it signifies
an important difference. “Big picture event storming” — the traditional
way Alberto described it — has its focus on time moving forward. Our
event flow diagram focused on detecting systems, boundaries, and
relations between them - hence the difference.

---

# Pagina 211

For example, here's a diagram of what the flow of cart to order could look
like with big picture event storming:

21. Notes on Event Storming 210

---

# Pagina 212

Remove
CartItem

Checkout
Cart

CartToOrder
Reactor

CreateOrder

You can see it’s much more linear and also repeats sticky notes like Cart
or Order.

| figured it was important to make this side note at the end of the book. |

didn't want this book to be “the definitive guide on event storming”, so it's
best to mention all caveats.

21. Notes on Event Storming 211

---

# Pagina 213

| would recommend looking into the original way of big picture event
storming, because there's much to learn from, even as a software
developer. I'll stick with a combination of both techniques: one for high
level discovering and one for low-level architecture.

---

# Pagina 214

DETAILS WORTH MENTIONING

There have been some small details throughout this book that might have
made you think and wonder why they are done a specific way. They
probably don't need a chapter on their own, so | want to address some of
them in this chapter to make sure there are no loose ends.

UUIDs: objects or strings

In my examples, | always used strings to represent UUIDs. It's a common
practice in the DDD community to actually model IDs with objects. By
doing so, you can leverage the type checker and static analysis tools and
prevent bugs. For example, a UUID belonging to a cart could be
represented with a CartUuid instead of a string. On top of that, an object
has more flexibility compared to a scalar type.

We're actually using UUID objects in our projects, but since | didn't find
them to add value in the standalone examples in this book, | opted for
strings.

Naming Aggregate Roots

You probably noticed that | always suffixed aggregate root classes
throughout this book: CartAggregateRoot, OrderAggregateRoot, etc.

| usually suffix my classes when there's a likely chance of name collisions.
Even though projections and aggregate roots live in separate
namespaces, | find that sharing the same name (e.g. Cart) adds
unnecessary cognitive overhead when programming, even when using an
IDE and auto-imports. This problem is only amplified within the context of
a book.

---

# Pagina 215

| deliberately chose to suffix aggregate roots instead of projections
because of the expectations of the Laravel audience: most Laravel
developers are used to naming their (read) models without suffix, and |
wanted to mirror that.

If you're starting a new event sourcing project though, my advice would
be to suffix projections and not the aggregate root. So Cart would be the
aggregate root, and CartProjection could be a name for the projection.

Aggregate Partials

This was already briefly mentioned in the chapter on aggregate entities —
a.k.a. partials — as well. In order to avoid confusion between the
structural pattern of splitting aggregate roots into several classes and
DDD entities, we’ve decided to rename AggregateEntity to
AggregatePartial in the latest version of our event sourcing package.


<a id="test-v2-2a8bf5cf9c"></a>

## test v2

Fonte `pdf/test-v2.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "test v2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test v2"
issues: []
discussions: []
status: draft
~~~

</details>

#

*Autore: *
*Generato automaticamente il 2025-05-19 15:21:46*
*Pagine: 215*

---



title: "test v2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test v2"
issues: []
discussions: []
# EVENT SOURCING IN LARAVEL A Beyond CRUD strategy By Brent Roose EVENT-SOURCING-LARAVEL.COM


Ԇ @ǓڂƉŴƗÄ^ ڂʎǵ˱Ɏ͝Ո́˱ڂɂ́ͽ̿͝ɟڂͮ́ڂͮ͝ǵ̿ͮڂͽ͝ʡ˱ʄ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ˱ڂˍǵ̿ʄɟڂǵ̵̵͝ձ @̿ɟ˱ͮڂż́́͝ɟ


ԇ ŴͽȻˍʡ͝ʎɟɎڂԇԅԇԆڂȻΰڂƉ̵ǵͮʡɟձ żɟΞʡɟ΢ɟ̿͝մڂ̿ɟɟ˅ڂǃǵ˱ڂɎɟ̿ڂ ɟ̿ͮɟ˱հڂġǵͮͮʎʡǵ͝ڂĩ́Ȼǵɂ˅հڂƉͮɟ̵ʎɟ˱ڂġ́́˱հڂǆ́ͽͮɟ̿ڂ@̿́ͽ΢ɟ̿͝ڂ Sɟ͝ʡʄ˱ڂԧڂɂ́˪̵́͝ʡͮʡ́˱մڂƉɟȻǵͮ͝ʡǵ˱ڂSɟڂSɟΰ˱ɟհڂǆʡˍˍɟ˪ڂǃǵ˱ڂ@́ɂ˅ͮ͝ǵˍ Ɨʎʡ͝ڂȻ́́˅ڂʡ͝ڂǵڂɎʡͮ͝ʡˍˍǵͮʡ́˱ڂ́ɿڂͮʎɟڂˍɟ́͝͝˱͝ڂˍɟǵ̿˱ɟɎڂȻΰڂͮʎɟڂƉ̵ǵͮʡɟڂͮɟǵ˪ڂͮʎɟڂ̵ǵͮ͝ڂͮ΢́ڂΰɟǵ̿͝մڂ Ɏ̿ʡǵǵ˱հڂˍɟΫհڂ@̿ɟ˱ͮհڂćɟɿհڂ̿ɟɟ˅հڂĩʡɟˍ͝հڂżʡǵ͝հڂżͽȻɟ˱հڂƉɟȻǵͮ͝ʡǵ˱հڂǆʡˍˍɟ˪հڂǵ˱Ɏڂǆ́ͽͮɟ̿ձ ǃɟ̿͝ʡ́˱ڂԆԇǵԎԅɿԊ՞Ԇڂ Ɨ́ڂ̿ɟ̵́̿ͮڂɟ̿̿́̿͝հڂ̵ˍɟǵ͝ɟڂ͝ɟ˱Ɏڂǵڂ˱́ͮɟڂͮ́ڂʡ˱ɿ́Ժ̵͝ǵͮʡɟձȻɟձ H̿ɟǵͮɟɎڂʡ˱ڂ@ɟˍʄʡͽ˪ձ


ԉ Ŵ̿ɟɿǵɂɟ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ä˱ͮ̿́Ɏͽɂͮʡ́˱ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ŵǵ̿ͮڂԘչ Ɨʎɟڂ@ǵ͝ʡɂ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԙո ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԙո Ɨʎɟڂ^Ξɟ˱ͮڂ@ͽ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԛո ^Ξɟ˱ͮ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԛո ġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԝո Ɖͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԝո Ŵ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԟո ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԟո żɟǵɂͮ́̿͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԡո ʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ŵǵ̿ͮڂԙչ ɎΞǵ˱ɂɟɎڂŴǵͮͮɟ̿˱͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԙԗո Ɖͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԘԘո ʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԙԙո Ɖͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԘԚո ƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԙԛո HŻżƉ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԘԜո Ɖǵʄǵ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ŵǵ̿ͮڂԚչ Hʎǵˍˍɟ˱ʄɟ͝ڂ΢ʡͮʎڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԙԝո ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԘԞո Ɖ˱ǵ̵͝ʎ́ͮͮʡ˱ʄ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ Ԙԟո ġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԘԠո Ŵǵ̿ͮʡǵˍڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԙԗո Sɟ̵ˍ́ΰ˪ɟ˱ͮڂƉͮ̿ǵͮɟʄʡɟ͝ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԙԘո ĩ́ͮɟ͝ڂ́˱ڂ^Ξɟ˱ͮڂƉͮ́̿˪ʡ˱ʄ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԙԙո Sɟͮǵʡˍ͝ڂǆ́̿ͮʎڂġɟ˱ͮʡ́˱ʡ˱ʄ ձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձձ ԛ ԟ ԘԞ Ԙԟ ԙԟ ԚԘ ԚԞ ԛԛ ԝԚ ԞԜ ԟԚ ԠԜ ԘԘԙ ԘԘԚ Ԙԙԟ ԘԚԟ Ԙԛԟ Ԙԝԙ ԘԝԞ ԘԞԚ ԘԞԛ ԘԟԜ ԘԟԠ ԘԠԝ ԙԗԙ ԙԗԟ ԙԘԚ


Ԋ Śڂΰ́ͽڂ˅˱́΢ڂͮʎɟڂɿɟɟˍʡ˱ʄڂ́ɿڂˍ́́˅ʡ˱ʄڂȻǵɂ˅ڂ́˱ڂΰ́ͽ̿ڂ́ˍɎڂɂ́Ɏɟڂǵ˱Ɏڂͮʎʡ˱˅ʡ˱ʄڂͮ́ ΰ́ͽ̿͝ɟˍɿհڂգ΢ʎǵͮڂ΢ǵ͝ڂÄڂɎ́ʡ˱ʄԬդڂÄڂɎ́ͽȻͮڂͮʎɟ̿ɟڂ΢ʡˍˍڂɟΞɟ̿ڂȻɟڂǵڂ̵̿́ʽɟɂͮڂ΢ʎɟ̿ɟڂÄ ΢́ͽˍɎ˱՟ͮڂ΢ǵ˱ͮڂͮ́ڂɂʎǵ˱ʄɟڂǵ˱ΰͮʎʡ˱ʄڂǵɿͮɟ̿ڂǵڂɿɟ΢ڂΰɟǵ̿͝ڂ́̿ڂɟΞɟ˱ڂͮ͝ǵ̿ͮڂ́Ξɟ̿ ǵʄǵʡ˱ڂɿ̿́˪ڂ͝ɂ̿ǵͮɂʎձڂǆʎɟͮʎɟ̿ڂͮʎǵͮ՟͝ڂǵڂ̵̿́ɎͽɂͮʡΞɟڂͮʎʡ˱ʄڂͮ́ڂɎ́ڂʡ͝ڂǵ˱́ͮʎɟ̿ ˪ǵͮͮɟ̿ڂȻɟɂǵͽ͝ɟڂ́ɿͮɟ˱ڂʡͮڂʡ͝˱՟ͮڂͮʎɟڂ΢ʡ͝ɟͮ͝ڂɂʎ́ʡɂɟհڂȻͽͮڂͮʎǵͮ՟͝ڂľČձڂƉͮʡˍˍհڂÄڂɂǵ˱՟ͮ ͝ʎǵ˅ɟڂͮʎɟڂɿɟɟˍʡ˱ʄڂ́ɿڂ΢ʡ͝ʎʡ˱ʄڂÄڂ˅˱ɟ΢ڂȻɟͮͮɟ̿ڂգȻǵɂ˅ڂͮʎɟ˱դձ Ä՟ΞɟڂȻɟʄͽ˱ڂͮ́ڂͽ͝ɟڂͮʎ́͝ɟڂɿɟɟˍʡ˱ʄ͝ڂ΢ʎɟ˱ɟΞɟ̿ڂÄڂͮ͝ǵ̿ͮڂǵڂ˱ɟ΢ڂ̵̿́ʽɟɂͮձڂÄڂͮʎʡ˱˅ ǵȻ́ͽͮڂ̵̿ɟΞʡ́ͽ͝ڂ̵̿́ʽɟɂͮ͝ڂǵ˱Ɏڂͮʎɟʡ̿ڂɎʡɿɿʡɂͽˍͮʡɟ͝հڂǵ˱Ɏڂǵʡ˪ڂͮ́ڂǵΞ́ʡɎڂͮʎɟ˪ڂ˱́΢ ͮʎǵͮڂÄڂʎǵΞɟڂǵڂɂˍɟǵ˱ڂ͝ˍǵͮɟձڂĖ́́˅ʡ˱ʄڂȻǵɂ˅ڂ́˱ڂͮʎɟڂˍǵͮ͝ڂͮʎ̿ɟɟڂ̵̿́ʽɟɂͮ͝ڂÄ՟ΞɟڂɎ́˱ɟ Բɟǵɂʎڂͮǵ˅ʡ˱ʄڂǵȻ́ͽͮڂͮ΢́ڂΰɟǵ̿͝ԳհڂÄڂɂǵ˱ڂ͝ɟɟڂʎ́΢ڂͮʎǵͮڂͮ̿͝ǵͮɟʄΰڂʎǵ͝ڂ΢́̿˅ɟɎձ ^Ξɟ̿ΰڂ˱ɟ΢ڂ̵̿́ʽɟɂͮڂʎǵ͝ڂȻɟɟ˱ڂȻɟͮͮɟ̿ڂǵ˱Ɏڂ˪́̿ɟڂ̵́ˍʡ͝ʎɟɎհڂǵ˱ɎڂɟΞɟ̿ΰڂ˱ɟ΢ ̵̿́ʽɟɂͮڂʎǵ͝ڂȻɟɟ˱ڂȻͽʡˍͮڂ́˱ڂͮʎɟڂ˅˱́΢ˍɟɎʄɟڂ́ɿڂ̵̿ɟΞʡ́ͽ͝ڂ́˱ɟ͝ձڂÄڂɎ́ͽȻͮڂͮʎʡ͝ ˍɟǵ̿˱ʡ˱ʄڂ̵̿́ɂɟ͝͝ڂ΢ʡˍˍڂɟΞɟ̿ڂ̵ͮ́͝մڂ΢ʎɟ˱ڂ˪ΰڂ˅˱́΢ˍɟɎʄɟڂǵ˱Ɏڂ͝˅ʡˍˍڂʄ̿́΢͝հڂÄ՟ˍˍڂȻɟ ǵȻˍɟڂͮ́ڂͮǵɂ˅ˍɟڂ˪́̿ɟڂɂ́˪̵ˍɟΫڂ̵̿́ʽɟɂͮ͝հڂɿ́̿ɂʡ˱ʄڂ˪ɟڂͮ́ڂʡ˪̵̿́Ξɟڂɿͽ̿ͮʎɟ̿ձ Ɨ́ڂ˪ɟհڂͮʎʡ͝ڂգˍʡɿɟɂΰɂˍɟڂ́ɿڂǵڂɎɟΞɟˍ̵́ɟ̿՟͝ڂǵȻʡˍʡͮΰդմڂͮʎɟڂɂ́˱ͮ͝ǵ˱ͮڂˍɟǵ̿˱ʡ˱ʄհ ʄ̿́΢ʡ˱ʄڂǵ˱Ɏڂʡ˪̵̿́Ξʡ˱ʄհڂɎʡ͝ɂ́Ξɟ̿ʡ˱ʄڂ˱ɟ΢ڂͮʎʡ˱ʄ͝հڂǵʄǵʡ˱ڂǵ˱Ɏڂǵʄǵʡ˱հڂʡ͝ڂ΢ʎǵͮ ˪ǵ˅ɟ͝ڂͮʎʡ͝ڂʽ́Ȼڂ΢́̿ͮʎ΢ʎʡˍɟձ Ɨʎʡ͝ڂȻ́́˅ڂɎɟ͝ɂ̿ʡȻɟ͝ڂͮʎɟڂ˱ɟΫͮڂͮ͝ɟ̵ڂʡ˱ڂ˪ΰڂɎɟΞɟˍ̵́ɟ̿՟͝ڂʽ́ͽ̿˱ɟΰڂǵ˱Ɏڂǵʡ˪͝ڂͮ́ ͮɟǵɂʎڂΰ́ͽڂǵ͝ڂ΢ɟˍˍձڂÄڂɂ́˱͝ʡɎɟ̿ڂʡͮڂͮʎɟڂ͝ͽɂɂɟ́̿͝͝ڂͮ́ڂ˪ΰڂ̵̿ɟΞʡ́ͽ͝ڂȻ́́˅ գĖǵ̿ǵΞɟˍڂ@ɟΰ́˱ɎڂHżƣSդڂՌڂΰ́ͽڂɎ́˱՟ͮڂ˱ɟɟɎڂͮ́ڂ̿ɟǵɎڂʡͮڂͮ́ڂɿ́ˍˍ́΢ڂǵˍ́˱ʄڂ΢ʡͮʎ ͮʎʡ͝ڂ́˱ɟհڂǵ˱Ɏڂͮʎʡ͝ڂȻ́́˅ڂǵˍ́͝ڂɎ́ɟ͝˱՟ͮڂ˪ǵ˅ɟڂĖǵ̿ǵΞɟˍڂ@ɟΰ́˱ɎڂHżƣSڂ́Ȼ́͝ˍɟͮɟձ Ä˱ڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ڂȻ́́˅հڂ˪ΰڂɂ́ˍˍɟǵʄͽɟڂ̿ɟɟ˅ڂͮ͝ǵͮɟɎմڂգƗʎɟ̿ɟ՟͝ڂ˱́ڂǵ̵̵̿́ǵɂʎ ͮʎǵͮڂʡ͝ڂʡ˱ʎɟ̿ɟ˱ͮˍΰڂ̿ʡʄʎͮڂ́̿ڂ΢̿́˱ʄդձ


ԋ Äڂɂǵ˱ڂ΢ʎ́ˍɟʎɟǵ̿ͮɟɎˍΰڂǵʄ̿ɟɟڂ΢ʡͮʎڂͮʎʡ͝ڂͮ͝ǵͮɟ˪ɟ˱ͮմڂͮʎɟ̿ɟ՟͝ڂ˱́ڂ̿ʡʄʎͮڂ́̿ڂ΢̿́˱ʄ ΢ǵΰձڂ ́΢ɟΞɟ̿հڂ́͝˪ɟڂͮɟɂʎ˱ʡ̻ͽɟ͝ڂ˪ʡʄʎͮڂȻɟڂȻɟͮͮɟ̿ڂ͝ͽʡͮɟɎڂɿ́̿ڂ̵͝ɟɂʡɿʡɂ ̵̿́ʽɟɂͮ͝հڂ́ɿڂɂ́ͽ̿͝ɟհڂǵ˱Ɏڂͮʎʡ͝ڂȻ́́˅ڂ΢ʡˍˍڂɟΫ̵ˍ́̿ɟڂ́˱ɟڂ́ɿڂͮʎ́͝ɟڂͮɟɂʎ˱ʡ̻ͽɟ͝մڂǵ ΢ǵΰڂ́ɿڂɎɟ͝ʡʄ˱ʡ˱ʄڂ̵̿́ʽɟɂͮ͝ڂ΢ʡͮʎڂΞɟ̿ΰڂɂ́˪̵ˍɟΫڂ̵̿́ɂɟ͝͝ɟ͝ڂͮʎǵͮڂ˪ǵ˅ɟڂͮʎɟ˪ ʎʡʄʎˍΰڂɿˍɟΫʡȻˍɟڂǵ˱Ɏڂ͝ͽͮ͝ǵʡ˱ǵȻˍɟձڂǓ́ͽ՟ˍˍڂˍɟǵ̿˱ڂ˱ɟ΢ڂ΢ǵΰ͝ڂ́ɿڂͮʎʡ˱˅ʡ˱ʄڂǵȻ́ͽͮڂͮʎɟ գ̵̿́ʄ̿ǵ˪ڂɿˍ́΢դڂǵ˱Ɏڂ͝ʡ˪̵ˍʡɿΰڂ΢ʎǵͮڂ͝ɟɟ˪͝ڂͮ́ڂȻɟڂɟΫͮ̿ɟ˪ɟˍΰڂɂ́˪̵ˍɟΫ ̵̿́ɂɟ͝͝ɟ͝ձ ľ˱ڂ̿ɟǵɎʡ˱ʄڂͮʎʡ͝ڂȻ́́˅ ˍˍڂɟΫǵ˪̵ˍɟ͝ڂǵ̿ɟڂ΢̿ʡͮͮɟ˱ڂʡ˱ڂŴ Ŵڂԏհڂǵ˱Ɏڂ˪́ͮ͝ڂ́ɿڂͮʎɟ˪ڂ΢ʡˍˍڂȻɟڂʡ˱ڂͮʎɟڂɂ́˱ͮɟΫͮ ́ɿڂǵڂĖǵ̿ǵΞɟˍڂǵ̵̵ˍʡɂǵͮʡ́˱ձڂ ́΢ɟΞɟ̿հڂΰ́ͽڂɎ́˱՟ͮڂ˱ɟɟɎڂǵ˱ΰڂ̵̿ʡ́̿ڂ˅˱́΢ˍɟɎʄɟڂ́ɿ ͮʎɟ˪ڂͮ́ڂɿ́ˍˍ́΢ڂǵˍ́˱ʄնڂΰ́ͽڂɂǵ˱ڂǵ̵̵ˍΰڂͮʎɟڂ͝ǵ˪ɟڂ̵ǵͮͮɟ̿˱͝ڂǵ˱Ɏڂ̵̿ʡ˱ɂʡ̵ˍɟ͝ڂʡ˱ ǵ˱ΰڂ̵̿́ʽɟɂͮڂ́̿ڂɿ̿ǵ˪ɟ΢́̿˅ձ ǆʎɟͮʎɟ̿ڂΰ́ͽڂǵˍ̿ɟǵɎΰڂʎǵΞɟڂͮʎɟ́̿ɟͮʡɂǵˍڂ́̿ڂ̵̿ǵɂͮʡɂǵˍڂɟΫ̵ɟ̿ʡɟ˱ɂɟڂ΢ʡͮʎڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄհڂ́̿ڂ΢ʎɟͮʎɟ̿ڂΰ́ͽ՟Ξɟڂ˱ɟΞɟ̿ڂɟΞɟ˱ڂʎɟǵ̿Ɏڂ́ɿڂʡͮհڂΰ́ͽ՟ˍˍڂȻɟڂǵȻˍɟڂͮ́ڂˍɟǵ̿˱ ɿ̿́˪ڂͮʎʡ͝ڂȻ́́˅ձڂǆɟ՟ˍˍڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂͮʎɟڂΞɟ̿ΰڂȻǵ͝ʡɂ͝ڂ́ɿڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂǵ˱ڂɟΞɟ˱ͮՈ Ɏ̿ʡΞɟ˱ڂ˪ʡ˱Ɏ͝ɟͮհڂͮʎɟ˱ڂ΢ɟ՟ˍˍڂʡ˱ͮ̿́Ɏͽɂɟڂͮʎɟڂɿ́ͽ˱Ɏǵͮʡ́˱͝ڂ́ɿڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄ ǵ˱Ɏڂͮʎɟڂ̵ǵͮͮɟ̿˱͝ڂͮʎǵͮڂɂ́˪ɟڂ΢ʡͮʎڂʡͮհڂǵ˱Ɏڂɿʡ˱ǵˍˍΰհڂ΢ɟ՟ˍˍڂɂ́Ξɟ̿ڂʡ˱ՈɎɟ̵ͮʎڂ̵ͮ́ʡɂ͝ձ Ɖ́ڂʡɿڂΰ́ͽ՟̿ɟڂǵˍ̿ɟǵɎΰڂɿǵ˪ʡˍʡǵ̿ڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂΰ́ͽڂɂ́ͽˍɎڂɂʎ́́͝ɟڂͮ́ڂ͝˅ʡ̵ ͮʎɟڂɿʡ̿ͮ͝ڂ̵ǵ̿ͮڂ́ɿڂͮʎʡ͝ڂȻ́́˅ڂ́̿ڂɂ́˪ɟڂȻǵɂ˅ڂͮ́ڂʡͮڂǵɿͮɟ̿ڂΰ́ͽ՟Ξɟڂ̿ɟǵɎڂͮʎɟڂ˪́̿ɟ ɂ́˪̵ˍɟΫڂ̵ͮ́ʡɂ͝ձ ǆʎɟ˱ɟΞɟ̿ڂΰ́ͽڂɟ˱ɂ́ͽ˱ͮɟ̿ڂǵڂȻˍ́ɂ˅ڂˍʡ˅ɟڂͮʎʡ͝հڂʡͮ՟ˍˍڂ͝ʎ́΢ڂΰ́ͽڂʎ́΢ڂͮ́ڂͮɟͮ͝ ̵͝ɟɂʡɿʡɂڂɂ́˪̵́˱ɟ˱ͮ͝ձڂƉ̵ɟɂʡɿʡɂǵˍˍΰհڂͮʎɟڂɿʡ̿ͮ͝ڂ̵ǵ̿ͮڂ́ɿڂͮʎʡ͝ڂȻ́́˅ڂ΢ʡˍˍڂɿ́ɂͽ͝ڂ́˱ ǵˍˍڂͮʎɟڂȻͽʡˍɎʡ˱ʄڂȻˍ́ɂ˅͝ڂ˱ɟɟɎɟɎڂʡ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂɎɟ͝ʡʄ˱ڂǵ˱ɎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄն ʡͮ՟͝ڂͮʎ́͝ɟڂɂʎǵ̵ͮɟ̿͝ڂ΢ʎɟ̿ɟڂΰ́ͽ՟ˍˍڂɿʡ˱Ɏڂͮʎɟ͝ɟڂɎɟɎʡɂǵͮɟɎڂͮɟͮ͝ʡ˱ʄڂȻˍ́ɂ˅͝ձ


ԍ Sɟ˪́ڂǵ̵̵ @ͽ˱ɎˍɟɎڂ΢ʡͮʎڂͮʎʡ͝ڂɂ́ͽ̿͝ɟڂɂ́˪ɟ͝ڂǵڂɎɟ˪́ڂǵ̵̵մڂǵڂ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮձڂƗʎʡ͝ ̵ǵɂ˅ǵʄɟڂʎǵ͝ڂʄ̿́΢˱ڂͮ́ڂɿʡͮڂͮʎɟڂ˱ɟɟɎ͝ڂ́ɿڂͮʎʡ͝ڂȻ́́˅ڂȻͽͮڂɂ́ͽˍɎڂǵˍ́͝ڂȻɟڂǵ ͮ͝ɟ̵̵ʡ˱ʄڂͮ́͝˱ɟڂͮ́ڂͮ͝ǵ̿ͮڂΰ́ͽ̿ڂ˱ɟ΢ڂ̿ɟǵˍՈˍʡɿɟڂ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮڂ̵̿́ʽɟɂͮձڂǆɟ՟ˍˍ ́ɿͮɟ˱ڂ̿ɟɿɟ̿ڂͮ́ڂͮʎɟڂɎɟ˪́ڂǵ̵̵ڂͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅հڂ́͝ڂɎɟɿʡ˱ʡͮɟˍΰڂ˅ɟɟ̵ڂʡͮ ɂˍ́͝ɟڂȻΰձ ľ˱ɟڂɿɟǵͮͽ̿ɟڂ΢ɟ՟ˍˍڂ́ɿͮɟ˱ڂͽ͝ɟڂ΢ʎɟ˱ڂ΢̿ʡͮʡ˱ʄڂͮɟͮ͝͝ڂǵ̿ɟڂͮɟͮ͝ڂɿǵɂͮ́̿ʡɟ͝ձڂƗʎɟΰ ˍ́́˅ڂˍʡ˅ɟڂͮʎʡ͝մ ƣ˱ˍʡ˅ɟڂĖǵ̿ǵΞɟˍ՟͝ڂȻͽʡˍͮՈʡ˱ڂ˪́Ɏɟˍڂɿǵɂͮ́̿ʡɟ͝հڂ΢ɟڂ΢ʡˍˍڂ˱ɟɟɎڂǵڂ˪́̿ɟڂʄɟ˱ɟ̿ǵˍ ǵ̵̵̿́ǵɂʎڂͮ́ڂȻͽʡˍɎڂͮɟͮ͝ڂ́Ȼʽɟɂͮ͝ڂͮʎǵͮڂǵ̿ɟ˱՟ͮڂ˪́Ɏɟˍ͝հڂ́Ȼʽɟɂͮ͝ڂˍʡ˅ɟڂɟΞɟ˱ͮ͝հڂɿ́̿ ɟΫǵ˪̵ˍɟձڂƗʎǵͮ՟͝ڂ΢ʎΰڂ΢ɟ՟ˍˍڂͽ͝ɟڂͮʎɟ͝ɟڂ͝ʡ˪̵ˍɟڂɿǵɂͮ́̿ΰڂɂˍǵ͝͝ɟ͝ձڂÄɿڂΰ́ͽ՟̿ɟ ʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ڂʎ́΢ڂͮʎɟΰڂ΢́̿˅հڂΰ́ͽڂɂǵ˱ڂɂʎɟɂ˅ڂ́ͽͮڂͮʎɟڂ́͝ͽ̿ɂɟڂɂ́Ɏɟڂͮʎǵͮ ɂǵ˪ɟڂ΢ʡͮʎڂͮʎɟڂɎɟ˪́ڂǵ̵̵ˍʡɂǵͮʡ́˱ձ Čɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂͮʎǵͮڂͮɟͮ͝ʡ˱ʄڂʡ͝ڂɂ̿ͽɂʡǵˍڂ΢ʎɟ˱ڂȻͽʡˍɎʡ˱ʄڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ ǵ̵̵ˍʡɂǵͮʡ́˱͝ձڂÄڂ˅˱́΢ڂʡͮ՟͝ڂ́͝˪ɟͮʡ˪ɟ͝ڂͮɟ˪̵ͮʡ˱ʄڂͮ́ڂ͝˅ʡ̵ڂͮɟͮ͝ʡ˱ʄڂǵ˱Ɏڂɂ́˪ɟ Ȼǵɂ˅ڂͮ́ڂʡͮڂˍǵͮɟ̿հڂ́͝ڂÄ՟ΞɟڂɎ́˱ɟڂ˪ΰڂȻɟͮ͝ڂͮ́ڂ˅ɟɟ̵ڂɟΫǵ˪̵ˍɟ͝ڂǵ͝ڂ͝ʎ́̿ͮڂǵ͝ ̵́͝͝ʡȻˍɟڂǵ˱ɎڂɎʡ̿ɟɂͮˍΰڂͮ́ڂͮʎɟڂ̵́ʡ˱ͮձ Ś˱՟ͮڂ͝˅ʡ̵ڂͮɟͮ͝͝նڂΰ́ͽ՟ˍˍڂ͝ǵΞɟڂΰ́ͽ̿͝ɟˍɿڂǵڂˍ́ͮڂ́ɿڂͮ̿́ͽȻˍɟձ


Ԏ Äڂ̿ɟǵˍʡ͝ɟڂͮʎǵͮڂʡͮڂʡ͝ڂʡ˪̵́͝͝ʡȻˍɟڂͮ́ڂ΢̿ʡͮɟڂǵڂ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮڂͮʎǵͮڂɿʡͮ͝ڂɟΞɟ̿ΰ́˱ɟ՟͝ ˱ɟɟɎ͝ձڂ@ǵ͝ɟɎڂ́˱ڂ˪ΰڂ́΢˱ڂɟΫ̵ɟ̿ʡɟ˱ɂɟհڂÄڂ˅˱́΢ڂͮʎǵͮڂͮʎɟ̿ɟڂǵ̿ɟڂ́ɿͮɟ˱ڂˍ́ͮ͝ڂ́ɿ ͮʡ˱ΰڂɎɟͮǵʡˍ͝ڂǵ˱Ɏڂʡ˱ͮ̿ʡɂǵɂʡɟ͝ڂͮʎǵͮڂɂ́˪ɟڂ΢ʡͮʎڂǵڂɂˍʡɟ˱ͮ՟͝ڂȻͽ͝ʡ˱ɟ͝͝հڂǵ˱Ɏڂʡͮ ΢́ͽˍɎ˱՟ͮڂ˪ǵ˅ɟڂǵ˱ΰڂ͝ɟ˱͝ɟڂͮ̿ΰʡ˱ʄڂͮ́ڂɂ́Ɏɟڂǵˍˍڂ́ɿڂͮʎ́͝ɟڂ̵́͝͝ʡȻʡˍʡͮʡɟ͝ڂʡ˱ڂ́˱ɟ ̵ǵɂ˅ǵʄɟձڂƗʎǵͮ՟͝ڂ΢ʎΰհڂʡɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂͽ͝ɟڂͮʎʡ͝ڂɂ́Ɏɟڂǵ͝ڂͮʎɟڂͮ͝ǵ̿ͮʡ˱ʄڂ̵́ʡ˱ͮڂɿ́̿ ΰ́ͽ̿ڂ˱ɟ΢ڂ̵̿́ʽɟɂͮհڂΰ́ͽ՟̿ɟڂɿ̿ɟɟڂͮ́ڂͽ͝ɟڂǵ˱Ɏڂɂʎǵ˱ʄɟڂʡͮڂʡ˱ڂ΢ʎǵͮɟΞɟ̿ڂ΢ǵΰڂΰ́ͽ̿ ̵̿́ʽɟɂͮڂ̿ɟ̻ͽʡ̿ɟ͝ձ ǆʡͮʎڂǵˍˍڂ́ɿڂͮʎǵͮڂȻɟʡ˱ʄڂ͝ǵʡɎհڂʡͮ՟͝ڂͮʡ˪ɟڂͮ́ڂɎʡΞɟڂʡ˱ձڂÄڂʎ̵́ɟڂΰ́ͽڂʎǵΞɟڂɿͽ˱Ԩ


ԏ Ɨ́ڂ˪ǵ˱ΰڂɎɟΞɟˍ̵́ɟ̿͝հڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂǵڂ˪ǵʄʡɂǵˍڂȻɟǵͮ͝ڂͮʎǵͮ՟͝ڂͽ͝ɟɎڂͮ́ ȻͽʡˍɎڂɟΫͮ̿ɟ˪ɟˍΰڂɂ́˪̵ˍɟΫհڂ́ɿͮɟ˱ڂɎʡͮ̿͝ʡȻͽͮɟɎڂ̵̿́ʽɟɂͮ͝ձڂ˱Ɏڂͮʎɟ̿ɟ՟͝ڂʄ́́Ɏ ̿ɟǵ́͝˱ڂɿ́̿ڂͮʎǵͮմڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂǵڂ̵ǵͮͮɟ̿˱ڂͮʎǵͮڂɿ́̿ɂɟ͝ڂɂ́Ɏɟڂͮ́ڂȻɟڂȻͽʡˍͮڂʡ˱ ǵڂ΢ǵΰڂͮʎǵͮڂɿʡͮ͝ڂͮʎ́͝ɟڂɂ́˪̵ˍɟΫڂ̵̿́ʽɟɂͮ͝ڂɟΫɂɟ̵ͮʡ́˱ǵˍˍΰڂ΢ɟˍˍձ ǆ́̿Ɏ͝ڂˍʡ˅ɟڂգ˪́Ɏͽˍǵ̿ʡφɟɎդհڂգɎʡͮ̿͝ʡȻͽͮɟɎդհڂգ͝ɂǵˍǵȻˍɟդڂǵ˱ɎڂգΞɟ̿͝ǵͮʡˍɟդհڂɂ́˪ɟڂͮ́ ˪ʡ˱Ɏڂͮ́ڂɎɟ͝ɂ̿ʡȻɟڂʡͮڂՈڂɂʎǵ̿ǵɂͮɟ̿ʡͮ͝ʡɂ͝ڂΰ́ͽڂɂǵ˱՟ͮڂɎ́ڂ΢ʡͮʎ́ͽͮڂʡɿڂΰ́ͽ՟̿ɟڂȻͽʡˍɎʡ˱ʄ ǵ̵̵ˍʡɂǵͮʡ́˱͝ڂǵͮڂ͝ɂǵˍɟձڂƗʎʡ˱˅ڂǵȻ́ͽͮڂǵڂ̵̵́ͽˍǵ̿ڂ΢ɟȻ͝ʎ̵́ڂ́̿ڂǵڂȻǵ˱˅հڂʎǵ˱Ɏˍʡ˱ʄ ˪ǵΰȻɟڂͮʎ́ͽ͝ǵ˱Ɏ͝ڂʡɿڂ˱́ͮڂ˪ʡˍˍʡ́˱͝ڂ́ɿڂͮ̿ǵ˱͝ǵɂͮʡ́˱͝ڂ̵ɟ̿ڂ͝ɟɂ́˱Ɏձڂ^Ξɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂ˪́ͮ͝ڂ́ɿͮɟ˱ڂǵ́͝͝ɂʡǵͮɟɎڂ΢ʡͮʎڂͮʎ́͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂ̵̿́ʽɟɂͮ͝ձ ˱Ɏڂͮʎͽ͝հڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂ̿ǵ̿ɟˍΰڂɟΞɟ̿ڂͽ͝ɟɎڂʡ˱ڂ͝˪ǵˍˍɟ̿ڂ̵̿́ʽɟɂͮ͝մڂͮʎɟڂ́˱ɟ͝ ˪ǵ˱ΰڂɎɟΞɟˍ̵́ɟ̿͝ڂɎɟǵˍڂ΢ʡͮʎհڂͮʎɟڂ́˱ɟ͝ڂ˪ǵ˱ΰڂ́ɿڂ˪ΰڂ̿ɟʄͽˍǵ̿ڂȻˍ́ʄڂ̿ɟǵɎɟ̿͝ ΢́̿˅ڂ́˱ڂɎǵʡˍΰձڂÄڂͮʎʡ˱˅ڂͮʎʡ͝ڂʡ͝ڂȻɟɂǵͽ͝ɟڂ́ɿڂǵڂɿͽ˱Ɏǵ˪ɟ˱ͮǵˍڂ˪ʡͮ͝ǵ˅ɟڂ́ɿڂ΢ʎǵͮڂ΢ɟ ͮʎʡ˱˅ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝ձ


Ԑ ǆʎɟ˱ڂÄڂɎʡ͝ɂͽ͝͝ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂ̵ɟ̵́ˍɟڂ́ɿͮɟ˱ڂǵ͝͝ͽ˪ɟڂͮʎǵͮڂʡͮڂɂ́˪ɟ͝ڂ΢ʡͮʎ ͝ʡʄ˱ʡɿʡɂǵ˱ͮڂ́Ξɟ̿ʎɟǵɎڂǵ˱Ɏڂͮʎǵͮڂͮʎǵͮڂ́Ξɟ̿ʎɟǵɎڂʡ͝˱՟ͮڂʽͽͮ͝ʡɿʡɟɎڂʡ˱ڂ͝˪ǵˍˍɟ̿ ̵̿́ʽɟɂͮ͝ձڂƗʎɟΰڂ͝ǵΰڂͮʎǵͮڂͮʎɟ̿ɟ՟͝ڂ́͝˪ɟڂ̵ʡΞ́ͮڂ̵́ʡ˱ͮհڂɎɟͮɟ̿˪ʡ˱ɟɎڂȻΰڂͮʎɟڂ͝ɂ̵́ɟ ́ɿڂͮʎɟڂ̵̿́ʽɟɂͮհڂ΢ʎɟ̿ɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̿ɟɎͽɂɟ͝ڂɂ́ͮ͝͝հڂ΢ʎʡˍɟڂʡ˱ڂ͝˪ǵˍˍɟ̿ ̵̿́ʽɟɂͮ͝հڂʡͮڂ΢́ͽˍɎڂʡ˱ͮ̿́Ɏͽɂɟڂǵڂɂ́ͮ͝ڂ́Ξɟ̿ʎɟǵɎձ ˱Ɏհڂ́ɿڂɂ́ͽ̿͝ɟհڂͮʎʡ͝ڂʡ͝ڂǵ˱ڂ́Ξɟ̿͝ʡ˪̵ˍʡɿʡɂǵͮʡ́˱հڂȻͽͮڂʡͮڂΞʡ͝ͽǵˍʡφɟ͝ڂͮʎɟڂǵ̿ʄͽ˪ɟ˱ͮ Ξɟ̿ΰڂ΢ɟˍˍնڂ΢ɟڂ͝ʎ́ͽˍɎڂ́˱ˍΰڂͽ͝ɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ˱ڂ̵̿́ʽɟɂͮ͝ڂ΢ʎɟ̿ɟڂ΢ɟ՟̿ɟڂ͝ͽ̿ɟ ʡͮ՟ˍˍڂȻɟڂ΢́̿ͮʎڂʡͮձ Ɨʎɟڂ̵̿́Ȼˍɟ˪ڂ΢ʡͮʎڂͮʎʡ͝ڂͮ͝ǵͮɟ˪ɟ˱ͮڂʡ͝ڂͮʎǵͮڂʡͮڂɎ́ɟ͝˱՟ͮڂͮǵˍ˅ڂǵȻ́ͽͮڂʽͽͮ͝ڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄձڂÄͮڂͮǵˍ˅͝ڂǵȻ́ͽͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ΢ʡͮʎڂǵˍˍڂʡͮ͝ڂǵ́͝͝ɂʡǵͮɟɎڂ̵ǵͮͮɟ̿˱͝մ ǵʄʄ̿ɟʄǵͮɟ͝հڂ͝ǵʄǵ͝հڂ͝˱ǵ̵͝ʎ́ͮ͝հڂ͝ɟ̿ʡǵˍʡφǵͮʡ́˱հڂΞɟ̿͝ʡ́˱ʡ˱ʄհڂɂ́˪˪ǵ˱Ɏ͝ڂɟͮɂձ


Ԇԅ Ɨʎʡ͝ڂʡ͝ڂ΢ʎΰڂÄ՟Ɏڂ͝ǵΰڂ́ͽ̿ڂʄ̿ǵ̵ʎڂ͝ʎ́ͽˍɎڂˍ́́˅ڂ́͝˪ɟͮʎʡ˱ʄڂ˪́̿ɟڂˍʡ˅ɟڂͮʎʡ͝մ @ͽͮڂɎ́ɟ͝ڂʡͮڂɟΞɟ˱ڂ˪ǵ˅ɟڂ͝ɟ˱͝ɟڂͮ́ڂͽ͝ɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ΢ʡͮʎ́ͽͮڂͮʎɟڂ̵ǵͮͮɟ̿˱͝ ͮʎǵͮڂȻͽʡˍɎڂ́˱ڂ̵ͮ́ڂʡͮԬڂƗʎɟ̿ɟ՟͝ڂǵڂʄ́́Ɏڂ̿ɟǵ́͝˱ڂ΢ʎΰڂͮʎ́͝ɟڂ̵ǵͮͮɟ̿˱͝ڂɟΫʡͮ͝ձ Ɨʎ́͝ɟڂǵ̿ɟڂͮʎɟڂ̻ͽɟͮ͝ʡ́˱͝ڂÄڂ΢ǵ˱ͮڂͮ́ڂǵ˱͝΢ɟ̿ڂͮ́Ɏǵΰձ


ԆԆ ɟ̿ɟ՟͝ڂġǵ̿ͮʡ˱ڂ́΢ˍɟ̿՟͝ڂΞʡ͝ʡ́˱ڂ́˱ڂ΢ʎǵͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝մ Ä˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝մڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂǵȻ́ͽͮڂͮ́̿͝ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂͮʎɟʡ̿ ̿ɟ͝ͽˍͮձڂÄͮ՟͝ڂͮʎ́͝ɟڂɂʎǵ˱ʄɟ͝ڂͮʎǵͮڂ˪ǵ˅ɟڂͽ̵ڂͮʎɟڂɿʡ˱ǵˍڂͮ͝ǵͮɟڂ́ɿڂǵڂ̵̿́ʽɟɂͮձ ǆʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂͮʎɟڂ̻ͽɟͮ͝ʡ́˱ڂ́ɿڂգʡ͝ڂǵڂɂǵ̿ͮڂɂʎɟɂ˅ɟɎڂ́ͽͮդڂ͝ʎ́ͽˍɎڂȻɟ ǵ˱͝΢ɟ̿ɟɎڂȻΰڂˍ́́˅ʡ˱ʄڂǵͮڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂ̿ɟˍǵͮɟɎڂͮ́ڂͮʎǵͮڂɂǵ̿ͮڂǵ˱Ɏ ˱́ͮڂȻΰڂˍ́́˅ʡ˱ʄڂǵͮڂǵڂɂǵ̿ͮ՟͝ڂͮ͝ǵͮͽ͝ձ ǆɟڂɂǵ˱ڂ̻ͽɟ̿ΰڂǵ˱ڂǵ̵̵ˍʡɂǵͮʡ́˱՟͝ڂͮ͝ǵͮɟڂͮ́ڂɿʡ˱Ɏڂ́ͽͮڂͮʎɟڂɂͽ̿̿ɟ˱ͮڂͮ͝ǵͮɟڂ́ɿڂͮʎɟ ΢́̿ˍɎհڂǵ˱Ɏڂͮʎʡ͝ڂǵ˱͝΢ɟ̿͝ڂ˪ǵ˱ΰڂ̻ͽɟͮ͝ʡ́˱͝ձڂ ́΢ɟΞɟ̿հڂͮʎɟ̿ɟڂǵ̿ɟڂͮʡ˪ɟ͝ڂ΢ʎɟ˱ ΢ɟڂɎ́˱՟ͮڂʽͽͮ͝ڂ΢ǵ˱ͮڂͮ́ڂ͝ɟɟڂ΢ʎɟ̿ɟڂ΢ɟڂǵ̿ɟհڂ΢ɟڂǵˍ́͝ڂ΢ǵ˱ͮڂͮ́ڂ˅˱́΢ڂʎ́΢ڂ΢ɟ ʄ́ͮڂͮʎɟ̿ɟձ ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄڂɟ˱͝ͽ̿ɟ͝ڂͮʎǵͮڂǵˍˍڂɂʎǵ˱ʄɟ͝ڂͮ́ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂͮ͝ǵͮɟڂǵ̿ɟڂͮ́̿͝ɟɎڂǵ͝ ǵڂ͝ɟ̻ͽɟ˱ɂɟڂ́ɿڂɟΞɟ˱ͮ͝ձڂĩ́ͮڂʽͽͮ͝ڂɂǵ˱ڂ΢ɟڂ̻ͽɟ̿ΰڂͮʎɟ͝ɟڂɟΞɟ˱ͮ͝հڂ΢ɟڂɂǵ˱ڂǵˍ́͝ ͽ͝ɟڂͮʎɟڂɟΞɟ˱ͮڂˍ́ʄڂͮ́ڂ̿ɟɂ́˱ͮ̿͝ͽɂͮڂ̵ǵͮ͝ڂͮ͝ǵͮɟ͝հڂǵ˱Ɏڂǵ͝ڂǵڂɿ́ͽ˱Ɏǵͮʡ́˱ڂͮ́ ǵͽͮ́˪ǵͮʡɂǵˍˍΰڂǵɎʽͽͮ͝ڂͮʎɟڂͮ͝ǵͮɟڂͮ́ڂɂ̵́ɟڂ΢ʡͮʎڂ̿ɟͮ̿́ǵɂͮʡΞɟڂɂʎǵ˱ʄɟ͝ձ Ɨʎɟڂɿͽ˱Ɏǵ˪ɟ˱ͮǵˍڂʡɎɟǵڂ́ɿڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄڂʡ͝ڂͮʎǵͮڂ́ɿڂɟ˱͝ͽ̿ʡ˱ʄڂɟΞɟ̿ΰڂɂʎǵ˱ʄɟ ͮ́ڂͮʎɟڂͮ͝ǵͮɟڂ́ɿڂǵ˱ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʡ͝ڂɂǵ̵ͮͽ̿ɟɎڂʡ˱ڂǵ˱ڂɟΞɟ˱ͮڂ́Ȼʽɟɂͮհڂǵ˱Ɏڂͮʎǵͮ ͮʎɟ͝ɟڂɟΞɟ˱ͮڂ́Ȼʽɟɂͮ͝ڂǵ̿ɟڂͮʎɟ˪͝ɟˍΞɟ͝ڂͮ́̿͝ɟɎڂʡ˱ڂͮʎɟڂ͝ɟ̻ͽɟ˱ɂɟڂͮʎɟΰڂ΢ɟ̿ɟ ǵ̵̵ˍʡɟɎڂɿ́̿ڂͮʎɟڂ͝ǵ˪ɟڂˍʡɿɟͮʡ˪ɟڂǵ͝ڂͮʎɟڂǵ̵̵ˍʡɂǵͮʡ́˱ڂͮ͝ǵͮɟڂʡͮ͝ɟˍɿձ


Ԇԇ Ɨʎǵͮڂ́͝ͽ˱Ɏ͝ڂˍʡ˅ɟڂ́Ξɟ̿ʎɟǵɎڂʡ˱ɎɟɟɎհڂ́͝ڂ΢ʎǵͮڂǵ̿ɟڂͮʎɟڂȻɟ˱ɟɿʡͮ͝ڂ́ɿڂ͝ͽɂʎڂǵ˱ ǵ̵̵̿́ǵɂʎԬڂ́΢ˍɟ̿ڂˍʡͮ͝͝ڂͮʎ̿ɟɟմ H́˪̵ˍɟͮɟڂżɟȻͽʡˍɎմڂͮʎɟڂǵ̵̵ˍʡɂǵͮʡ́˱՟͝ڂͮ͝ǵͮɟڂɂǵ˱ڂȻɟڂͮʎ̿́΢˱ڂǵ΢ǵΰڂǵ˱Ɏ ̿ɟȻͽʡˍͮڂ́˱ˍΰڂȻΰڂˍ́́˅ʡ˱ʄڂǵͮڂɟΞɟ˱ͮ͝ձڂƗʎʡ͝ڂʄʡΞɟ͝ڂˍ́ͮ͝ڂ́ɿڂɿˍɟΫʡȻʡˍʡͮΰڂ΢ʎɟ˱ڂΰ́ͽ ˅˱́΢ڂɂʎǵ˱ʄɟ͝ڂͮ́ڂͮʎɟڂ̵̿́ʄ̿ǵ˪ڂɿˍ́΢ڂ́̿ڂɎǵͮǵڂͮ̿͝ͽɂͮͽ̿ɟڂ΢ʡˍˍڂʎǵ̵̵ɟ˱ڂʡ˱ڂͮʎɟ ɿͽͮͽ̿ɟڂՌڂÄ՟ˍˍڂʄʡΞɟڂǵ˱ڂɟΫǵ˪̵ˍɟڂ́ɿڂͮʎʡ͝ڂˍǵͮɟ̿ڂʡ˱ڂͮʎʡ͝ڂ̵́ͮ͝հڂ́͝ڂɎ́˱՟ͮڂ΢́̿̿ΰڂʡɿڂʡͮ ́͝ͽ˱Ɏ͝ڂǵڂȻʡͮڂǵȻͮ̿͝ǵɂͮڂɿ́̿ڂ˱́΢ձ Ɨɟ˪̵́̿ǵˍڂŻͽɟ̿ΰմڂΰ́ͽڂɂǵ˱ڂǵɂͮͽǵˍˍΰڂ̻ͽɟ̿ΰڂɟΞɟ˱ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ڂͮ́ڂ͝ɟɟ ΢ʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂͮʎɟڂ̵ǵͮ͝ձڂƗʎɟ̿ɟ՟͝ڂ˱́ͮڂʽͽͮ͝ڂͮʎɟڂɟ˱Ɏڂ̿ɟ͝ͽˍͮڂ́ɿڂ΢ʎǵͮ ʎǵ̵̵ɟ˱ɟɎնڂͮʎɟ̿ɟ՟͝ڂǵˍ́͝ڂͮʎɟڂˍ́ʄڂ́ɿڂɟΞɟ˱ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ձ ^Ξɟ˱ͮڂżɟ̵ˍǵΰմڂʡɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́հڂΰ́ͽڂɂǵ˱ڂ˪ǵ˅ɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂͮʎɟڂɟΞɟ˱ͮڂˍ́ʄڂͮ́ ɂ́̿̿ɟɂͮڂ˪ʡͮ͝ǵ˅ɟ͝ڂǵ˱Ɏڂ̿ɟ̵ˍǵΰڂɟΞɟ˱ͮ͝ڂɿ̿́˪ڂͮʎǵͮڂ̵́ʡ˱ͮڂ́˱ڂͮ́ڂ̿ɟȻͽʡˍɎڂǵ ɂ́̿̿ɟɂͮڂǵ̵̵ˍʡɂǵͮʡ́˱ڂͮ͝ǵͮɟձ Ɨʎɟ̿ɟ՟͝ڂ́˱ɟڂʡ˪̵́̿ͮǵ˱ͮڂͮʎʡ˱ʄڂ˪ʡ͝͝ʡ˱ʄڂʡ˱ڂ́΢ˍɟ̿՟͝ڂˍʡͮ͝ڂͮʎ́ͽʄʎմڂɟΞɟ˱ͮ͝ڂ˪́Ɏɟˍ ͮʡ˪ɟڂɟΫͮ̿ɟ˪ɟˍΰڂ΢ɟˍˍձڂƗʎɟΰڂǵ̿ɟڂ˪ͽɂʎڂɂˍ́͝ɟ̿ڂͮ́ڂʎ́΢ڂ΢ɟڂʎͽ˪ǵ˱͝ڂ̵ɟ̿ɂɟʡΞɟ ͮʎɟڂ΢́̿ˍɎڂͮʎǵ˱ڂHżƣSڂʡ͝ձ Ɨʎʡ˱˅ڂ́ɿڂ́͝˪ɟڂ̵̿́ɂɟ͝͝ڂʡ˱ڂΰ́ͽ̿ڂɎǵʡˍΰڂˍʡɿɟձڂÄͮڂɂ́ͽˍɎڂȻɟڂΰ́ͽ̿ڂ˪́̿˱ʡ˱ʄڂ̿́ͽͮʡ˱ɟհ ʡͮڂɂ́ͽˍɎڂȻɟڂΰ́ͽڂɎ́ʡ˱ʄڂʄ̿́ɂɟ̿ʡɟ͝հڂ˪ǵΰȻɟڂΰ́ͽڂǵͮͮɟ˱ɎɟɎڂǵڂɂˍǵ͝͝ڂ́̿ڂʎǵɎڂǵ ˪ɟɟͮʡ˱ʄڂǵͮڂ΢́̿˅նڂǵ˱ΰͮʎʡ˱ʄڂʄ́ɟ͝հڂǵ͝ڂˍ́˱ʄڂǵ͝ڂͮʎɟ̿ɟڂ΢ɟ̿ɟڂ͝ɟΞɟ̿ǵˍڂͮ͝ɟ̵͝ ʡ˱Ξ́ˍΞɟɎձ ĩ́΢ڂͮ̿ΰڂͮ́ڂɟΫ̵ˍǵʡ˱ڂͮʎǵͮڂ̵̿́ɂɟ͝͝ڂʡ˱ڂǵ͝ڂ˪ͽɂʎڂɎɟͮǵʡˍڂǵ͝ڂ̵́͝͝ʡȻˍɟձڂÄ՟ˍˍڂͮǵ˅ɟڂͮʎɟ ˪́̿˱ʡ˱ʄڂ̿́ͽͮʡ˱ɟڂǵ͝ڂǵ˱ڂɟΫǵ˪̵ˍɟմ Äڂʄɟͮڂͽ̵ڂǵͮڂԋڂġ ÄڂȻ̿ͽ͝ʎڂ˪ΰڂͮɟɟͮʎڂՌڂɎɟ˱ͮǵˍڂʎΰʄʡɟ˱ɟڂʡ͝ڂʡ˪̵́̿ͮǵ˱ͮ ÄڂʄɟͮڂɎ̿ɟ͝͝ɟɎ Äڂʄ́ڂɎ́΢˱ͮ͝ǵʡ̿͝ڂͮ́ڂ˪ǵ˅ɟڂǵڂɂ́ɿɿɟɟ Äڂʄ́ڂͮ́ڂ˪ΰڂʎ́˪ɟڂ́ɿɿʡɂɟڂԲ΢ʡͮʎڂ˪ΰڂɂ́ɿɿɟɟԳ ĩɟΫͮհڂÄڂ̿ɟǵɎڂͽ̵ڂ́˱ڂɟՈ˪ǵʡˍ͝ Äڂͮ͝ǵ̿ͮڂ΢̿ʡͮʡ˱ʄڂͮʎʡ͝ڂȻ́́˅ Վ Վ Վ Վ Վ Վ Վ Վ Վ Վ


Ԇԉ Ɨʎʡ˱˅ʡ˱ʄڂ΢ʡͮʎڂɟΞɟ˱ͮ͝ڂɂ́˪ɟ͝ڂ˱ǵͮͽ̿ǵˍˍΰڂͮ́ڂͽ͝հڂ˪ͽɂʎڂ˪́̿ɟڂ˱ǵͮͽ̿ǵˍˍΰڂͮʎǵ˱ ʎǵΞʡ˱ʄڂǵڂͮǵȻˍɟڂɂ́˱ͮǵʡ˱ʡ˱ʄڂͮʎɟڂͮ͝ǵͮɟڂ́ɿڂ΢ʎǵͮ՟͝ڂʎǵ̵̵ɟ˱ʡ˱ʄڂ̿ʡʄʎͮڂ˱́΢հڂǵ͝ڂ΢ʡͮʎ ǵڂHżƣSڂǵ̵̵̿́ǵɂʎձ Äɿڂΰ́ͽڂɂǵ˱ڂɎʡ͝ɂ́Ξɟ̿ڂǵڂգɿˍ́΢ڂ́ɿڂͮʡ˪ɟդڂʡ˱ڂ́͝˪ɟͮʎʡ˱ʄڂǵ͝ڂ˪ͽ˱Ɏǵ˱ɟڂǵ͝ڂ˪ΰ ˪́̿˱ʡ˱ʄڂ̿́ͽͮʡ˱ɟհڂ΢ʎǵͮڂǵȻ́ͽͮڂǵ˱ΰڂ̵̿́ɂɟ͝͝ڂɿ́̿ڂ́ͽ̿ڂɂˍʡɟ˱ͮڂ̵̿́ʽɟɂͮ͝Ԭڂġǵ˅ʡ˱ʄ Ȼ́́˅ʡ˱ʄ͝հڂ͝ɟ˱Ɏʡ˱ʄڂʡ˱Ξ́ʡɂɟ͝հڂ˪ǵ˱ǵʄʡ˱ʄڂʡ˱Ξɟ˱ͮ́̿ʡɟ͝հڂΰ́ͽڂ˱ǵ˪ɟڂʡͮնڂգͮʡ˪ɟդڂʡ͝ Ξɟ̿ΰڂ́ɿͮɟ˱ڂǵڂɂ̿ͽɂʡǵˍڂǵ̵͝ɟɂͮհڂǵ˱ɎڂHżƣSڂʡ͝˱՟ͮڂǵˍˍڂͮʎǵͮڂʄ́́Ɏڂʡ˱ڂ˪ǵ˱ǵʄʡ˱ʄڂʡͮ ͝ʡ˱ɂɟڂʡͮڂ́˱ˍΰڂ͝ʎ́΢͝ڂͮʎɟڂɂͽ̿̿ɟ˱ͮڂͮ͝ǵͮɟձ Ä՟˪ڂʄ́ʡ˱ʄڂͮ́ڂʄʡΞɟڂΰ́ͽڂǵ˱ڂɟΫǵ˪̵ˍɟڂ́ɿڂʎ́΢ڂɟΫͮ̿ɟ˪ɟˍΰڂ͝ʡ˪̵ˍɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄ ɂǵ˱ڂȻɟհڂ΢ʡͮʎ́ͽͮڂͮʎɟڂ˱ɟɟɎڂɿ́̿ڂǵ˱ΰڂɿ̿ǵ˪ɟ΢́̿˅ڂ́̿ڂʡ˱ɿ̿ǵͮ̿͝ͽɂͮͽ̿ɟհڂǵ˱Ɏڂ΢ʎɟ̿ɟ ͮʎɟ̿ɟ՟͝ڂ˱́ڂ́Ξɟ̿ʎɟǵɎڂɂ́˪̵ǵ̿ɟɎڂͮ́ڂHżƣSձڂÄ˱ڂɿǵɂͮհڂͮʎɟ̿ɟ՟͝ڂˍɟ͝͝ձ ÄڂʎǵΞɟڂǵڂȻˍ́ʄհڂǵ˱ɎڂÄڂͽ͝ɟڂ́́ʄˍɟڂ˱ǵˍΰͮʡɂ͝ڂͮ́ڂͮ̿ǵɂ˅ڂΞʡ͝ʡͮ́̿͝հڂ̵ǵʄɟڂΞʡɟ΢͝հڂɟͮɂձ ǵ˱́˱ΰ˪́ͽ͝ˍΰձڂľɿڂɂ́ͽ̿͝ɟհڂÄڂ˅˱́΢ڂ́́ʄˍɟڂʡ͝˱՟ͮڂͮʎɟڂ˪́ͮ͝ڂ̵̿ʡΞǵɂΰՈɿ́ɂͽ͝ɟɎհڂ́͝ Äڂ΢ǵ͝ڂͮʡ˱˅ɟ̿ʡ˱ʄڂ΢ʡͮʎڂǵˍͮɟ̿˱ǵͮʡΞɟ͝ձڂľ˱ɟڂɎǵΰڂÄڂ΢́˱Ɏɟ̿ɟɎڂʡɿհڂʡ˱ͮ͝ɟǵɎڂ́ɿڂ̿ɟˍΰʡ˱ʄ ́˱ڂɂˍʡɟ˱ͮՈ͝ʡɎɟڂͮ̿ǵɂ˅ʡ˱ʄհڂÄڂɂ́ͽˍɎڂ͝ʡ˪̵ˍΰڂ̿ɟˍΰڂ́˱ڂ˪ΰڂ͝ɟ̿Ξɟ̿ڂˍ́ʄ͝ڂͮ́ڂɎɟͮɟ̿˪ʡ˱ɟ ʎ́΢ڂ˪ǵ˱ΰڂ̵ǵʄɟ͝ڂ΢ɟ̿ɟڂΞʡ͝ʡͮɟɎձ Ɖ́հڂÄڂ΢̿́ͮɟڂǵڂˍʡͮͮˍɟڂ͝ɂ̿ʡ̵ͮڂͮʎǵͮڂ˪́˱ʡͮ́̿͝ڂ˪ΰڂĩÄĩǍڂǵɂɂɟ͝͝ڂˍ́ʄնڂʡͮڂɿʡˍͮɟ̿͝ڂ́ͽͮ ͮ̿ǵɿɿʡɂڂˍʡ˅ɟڂȻ́ͮ͝հڂɂ̿ǵ΢ˍɟ̿͝ڂɟͮɂձհڂǵ˱Ɏڂͮ́̿͝ɟ͝ڂɟǵɂʎڂΞʡ͝ʡͮڂǵ͝ڂǵڂˍʡ˱ɟڂʡ˱ڂǵڂɎǵͮǵȻǵ͝ɟ ͮǵȻˍɟձڂƉͽɂʎڂǵڂΞʡ͝ʡͮڂʎǵ͝ڂ́͝˪ɟڂɎǵͮǵڂǵ́͝͝ɂʡǵͮɟɎڂ΢ʡͮʎڂʡͮմڂͮʎɟڂƣżĖհڂͮʎɟ ͮʡ˪ɟͮ͝ǵ˪̵հڂͮʎɟڂͽ͝ɟ̿ڂǵʄɟ˱ͮհڂɟͮɂձ ˱Ɏڂͮʎǵͮ՟͝ڂʡͮձ ľʎհڂ΢ɟ̿ɟڂΰ́ͽڂɟΫ̵ɟɂͮʡ˱ʄڂ˪́̿ɟԬڂǆɟˍˍհڂÄڂɎʡɎڂɟ˱Ɏڂͽ̵ڂ΢̿ʡͮʡ˱ʄڂǵڂˍʡͮͮˍɟڂ˪́̿ɟڂɂ́Ɏɟ ͮ́ڂ˪ǵ˅ɟڂ˪ΰڂˍʡɿɟڂɟǵ͝ʡɟ̿ձڂ^͝͝ɟ˱ͮʡǵˍˍΰհڂ΢ʎǵͮڂ΢ɟڂʎǵΞɟڂʎɟ̿ɟڂǵˍ̿ɟǵɎΰڂʡ͝ڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄձڂÄڂ˅ɟɟ̵ڂǵڂɂʎ̿́˱́ˍ́ʄʡɂǵˍڂˍ́ʄڂ́ɿڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂ˪ΰ ǵ̵̵ˍʡɂǵͮʡ́˱հڂǵ˱ɎڂÄڂɂǵ˱ڂͽ͝ɟڂƉŻĖڂ̻ͽɟ̿ʡɟ͝ڂͮ́ڂǵʄʄ̿ɟʄǵͮɟڂͮʎɟڂɎǵͮǵհڂɿ́̿ ɟΫǵ˪̵ˍɟհڂͮ́ڂ͝ʎ́΢ڂΞʡ͝ʡͮ͝ڂ̵ɟ̿ڂɎǵΰձ


ԆԊ ľɿڂɂ́ͽ̿͝ɟհڂ΢ʡͮʎڂ˪ʡˍˍʡ́˱͝ڂ́ɿڂΞʡ͝ʡͮ͝ڂ́Ξɟ̿ڂͮʡ˪ɟհڂ̿ͽ˱˱ʡ˱ʄڂ̿ǵ΢ڂƉŻĖڂ̻ͽɟ̿ʡɟ͝ڂɂǵ˱ Ȼɟɂ́˪ɟڂͮɟɎʡ́ͽ͝հڂ́͝ڂÄڂǵɎɎɟɎڂ́˱ɟڂ̵ǵͮͮɟ̿˱ڂͮʎǵͮڂȻͽʡˍɎ͝ڂ́˱ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂՈ ̵̿́ʽɟɂͮʡ́˱͝ڂՈڂǵˍ́͝ڂ˅˱́΢˱ڂǵ͝ڂͮʎɟڂգ̿ɟǵɎڂ˪́Ɏɟˍդڂʡ˱ڂHŻżƉձ ^Ξɟ̿ΰڂͮʡ˪ɟڂÄڂͮ́̿͝ɟڂǵڂΞʡ͝ʡͮڂʡ˱ڂͮʎɟڂͮǵȻˍɟհڂÄڂǵˍ́͝ڂɎʡ̵͝ǵͮɂʎڂʡͮڂǵ͝ڂǵ˱ڂɟΞɟ˱ͮձڂƉɟΞɟ̿ǵˍ ͝ͽȻ͝ɂ̿ʡȻɟ̿͝ڂʎǵ˱Ɏˍɟڂͮʎɟ˪նڂɿ́̿ڂɟΫǵ˪̵ˍɟڂͮʎɟ̿ɟ՟͝ڂǵڂ͝ͽȻ͝ɂ̿ʡȻɟ̿ڂͮʎǵͮڂʄ̿́ͽ̵͝ Ξʡ͝ʡͮ͝ڂ̵ɟ̿ڂɎǵΰڂ΢ʎʡɂʎڂ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟ˪ڂʡ˱ڂǵڂͮǵȻˍɟڂ΢ʡͮʎڂͮ΢́ڂɂ́ˍͽ˪˱͝մڂ ǵ˱Ɏڂ ձڂÄͮ՟͝ڂʽͽͮ͝ڂǵڂɿɟ΢ڂˍʡ˱ɟ͝ڂ́ɿڂɂ́Ɏɟմ Śڂΰ́ͽڂ΢ǵ˱ͮڂΞʡ͝ʡͮ͝ڂ̵ɟ̿ڂ˪́˱ͮʎԬڂŴɟ̿ڂƣżĖԬڂÄ՟ˍˍڂʽͽͮ͝ڂ˪ǵ˅ɟڂ˱ɟ΢ڂ͝ͽȻ͝ɂ̿ʡȻɟ̿͝ձ ɟ̿ɟ՟͝ڂͮʎɟڂ˅ʡɂ˅ɟ̿ڂͮʎ́ͽʄʎմڂÄڂɂǵ˱ڂǵɎɎڂͮʎɟ˪ڂǵɿͮɟ̿ڂ˪ΰڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʡ͝ڂɎɟ̵ˍ́ΰɟɎ ǵ˱Ɏڂ̿ɟ̵ˍǵΰڂǵˍˍڂ̵̿ɟΞʡ́ͽ͝ˍΰՈͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂ́˱ڂͮʎɟ˪ձڂƉ́ڂɟΞɟ˱ڂ΢ʎɟ˱ڂÄڂɂʎǵ˱ʄɟ ˪ΰڂ̵̿́ʽɟɂͮ́̿͝ڂ́̿ڂǵɎɎڂ˱ɟ΢ڂ́˱ɟ͝հڂÄڂɂǵ˱ڂǵˍ΢ǵΰ͝ڂ̿ɟ̵ˍǵΰڂͮʎɟ˪ڂɿ̿́˪ڂͮʎɟڂ̵́ʡ˱ͮڂÄ ͮ͝ǵ̿ͮɟɎڂͮ́̿͝ʡ˱ʄڂɟΞɟ˱ͮ͝հڂǵ˱Ɏڂ˱́ͮڂʽͽͮ͝ڂɿ̿́˪ڂ΢ʎɟ˱ڂÄڂɎɟ̵ˍ́ΰɟɎڂǵڂ˱ɟ΢ڂɿɟǵͮͽ̿ɟձ


Ԇԋ Ɨʎʡ͝ڂ΢ǵ͝ڂɟ̵͝ɟɂʡǵˍˍΰڂͽ͝ɟɿͽˍڂʡ˱ڂͮʎɟڂȻɟʄʡ˱˱ʡ˱ʄմڂͮʎɟ̿ɟڂ΢ǵ͝ڂˍ́ͮ͝ڂ́ɿڂɎǵͮǵڂɂ́˪ʡ˱ʄ ʡ˱ڂͮʎǵͮڂ΢ɟ̿ɟڂȻ́ͮ͝ڂ́̿ڂͮ̿ǵɿɿʡɂڂͮʎǵͮڂ΢ɟ̿ɟ˱՟ͮڂ̿ɟǵˍڂͽ͝ɟ̿͝ձڂÄڂˍɟͮڂͮʎɟڂ͝ɂ̿ʡ̵ͮڂ̿ͽ˱ڂɿ́̿ڂǵ ɿɟ΢ڂɎǵΰ͝հڂ́Ȼ͝ɟ̿ΞɟɎڂͮʎɟڂ̿ɟ͝ͽˍͮ͝հڂǵɎɎɟɎڂ́͝˪ɟڂɟΫͮ̿ǵڂɿʡˍͮɟ̿ʡ˱ʄհڂͮʎ̿ɟ΢ڂǵ΢ǵΰڂǵˍˍ ̵̿́ʽɟɂͮʡ́˱ڂɎǵͮǵڂǵ˱Ɏڂ͝ʡ˪̵ˍΰڂ̿ɟ̵ˍǵΰɟɎڂǵˍˍڂΞʡ͝ʡͮ͝ڂǵʄǵʡ˱ձڂƗʎʡ͝ڂ΢ǵΰհڂÄڂ΢́ͽˍɎ˱՟ͮ ˱ɟɟɎڂͮ́ڂͮ͝ǵ̿ͮڂǵˍˍڂ́Ξɟ̿ڂǵʄǵʡ˱ڂɟΞɟ̿ΰڂͮʡ˪ɟڂÄڂ˪ǵɎɟڂǵڂɂʎǵ˱ʄɟڂͮ́ڂͮʎɟڂɎǵͮǵձ Hǵ˱ڂΰ́ͽڂʄͽɟ͝͝ڂʎ́΢ڂˍ́˱ʄڂʡͮڂͮ́́˅ڂͮ́ڂ͝ɟͮڂͽ̵ڂͮʎʡ͝ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂɟɎڂ̵̿́ʽɟɂͮԬڂƗ΢́ ʎ́ͽ̿͝հڂɿ̿́˪ڂͮ͝ǵ̿ͮڂͮ́ڂǵڂ΢́̿˅ʡ˱ʄڂ̵̿́Ɏͽɂͮʡ́˱ڂΞɟ̿͝ʡ́˱ձڂľɿڂɂ́ͽ̿͝ɟհڂÄڂͽ͝ɟɎڂǵ ɿ̿ǵ˪ɟ΢́̿˅ڂɿ́̿ڂǵڂS@Ėڂǵ˱Ɏڂǵ˱ڂɟΞɟ˱ͮڂȻͽ͝հڂȻͽͮڂ˱́ͮʎʡ˱ʄڂ̵͝ɟɂʡɿʡɂǵˍˍΰڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂ̿ɟˍǵͮɟɎձڂľΞɟ̿ڂͮʎɟڂ˱ɟΫͮڂɿɟ΢ڂɎǵΰ͝հڂÄڂɎʡɎڂ́͝˪ɟڂɿʡ˱ɟՈͮͽ˱ʡ˱ʄڂǵ˱Ɏ ǵɎɎɟɎڂ́͝˪ɟڂɂʎǵ̿ͮ͝ڂȻǵ͝ɟɎڂ́˱ڂ˪ΰڂ̵̿́ʽɟɂͮʡ́˱ڂͮǵȻˍɟ͝ڂɟͮɂձհڂȻͽͮڂͮʎɟڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂ͝ɟͮͽ̵ڂ΢ǵ͝ڂΞɟ̿ΰڂͮ̿͝ǵʡʄʎͮɿ́̿΢ǵ̿Ɏڂͮ́ڂȻͽʡˍɎձ ˱Ɏڂ́͝հڂʎɟ̿ɟ՟͝ڂͮʎɟڂ̵́ʡ˱ͮڂÄ՟˪ڂͮ̿ΰʡ˱ʄڂͮ́ڂ˪ǵ˅ɟմڂͮʎɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ˪ʡ˱Ɏ͝ɟͮڂʡ͝ ɟΫͮ̿ɟ˪ɟˍΰڂ̵́΢ɟ̿ɿͽˍڂʡ˱ڂ˪ǵ˱ΰڂ˅ʡ˱Ɏ͝ڂ́ɿڂ̵̿́ʽɟɂͮ͝ձڂĩ́ͮڂʽͽͮ͝ڂͮʎɟڂ́˱ɟ͝ڂͮʎǵͮ ̿ɟ̻ͽʡ̿ɟڂǵڂͮɟǵ˪ڂ́ɿڂԇԅڂɎɟΞɟˍ̵́ɟ̿͝ڂͮ́ڂ΢́̿˅ڂ́˱ڂɿ́̿ڂɿʡΞɟڂΰɟǵ̿͝ձڂƗʎɟ̿ɟڂǵ̿ɟڂ˪ǵ˱ΰ ̵̿́Ȼˍɟ˪͝ڂ΢ʎɟ̿ɟڂգͮʡ˪ɟդڂ̵ˍǵΰ͝ڂǵڂ͝ʡʄ˱ʡɿʡɂǵ˱ͮڂ̿́ˍɟհڂǵ˱Ɏڂ˪́ͮ͝ڂ́ɿڂͮʎ́͝ɟ ̵̿́Ȼˍɟ˪͝ڂɂǵ˱ڂȻɟڂ́͝ˍΞɟɎڂͽ͝ʡ˱ʄڂǵڂΞɟ̿ΰڂ͝ʡ˪̵ˍɟڂɿ́̿˪ڂ́ɿڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհ ΢ʡͮʎ́ͽͮڂǵ˱ΰڂ́Ξɟ̿ʎɟǵɎձ Ä˱ڂɿǵɂͮհڂǵڂHżƣSڂǵ̵̵̿́ǵɂʎڂ΢́ͽˍɎڂʎǵΞɟڂɂ́ͮ͝ڂ˪ɟڂ΢ǵΰڂ˪́̿ɟڂͮʡ˪ɟڂͮ́ڂȻͽʡˍɎڂͮʎʡ͝ ǵ˱ǵˍΰͮʡɂ͝ڂ̵̿́ʽɟɂͮձڂ^Ξɟ̿ΰڂͮʡ˪ɟڂÄڂ˪ǵɎɟڂǵڂɂʎǵ˱ʄɟհڂÄڂ΢́ͽˍɎڂʎǵΞɟڂͮ́ڂ΢ǵʡͮڂǵڂɿɟ΢ Ɏǵΰ͝ڂͮ́ڂɟ˱͝ͽ̿ɟڂͮʎʡ͝ڂɂʎǵ˱ʄɟڂ΢ǵ͝ڂɟɿɿɟɂͮʡΞɟڂ΢ʡͮʎڂ̿ɟǵˍՈˍʡɿɟڂΞʡ͝ʡͮ͝ձڂ^Ξɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂǵˍˍ́΢ɟɎڂ˪ɟڂԲǵڂ͝ʡ˱ʄˍɟڂɎɟΞɟˍ̵́ɟ̿Գڂͮ́ڂȻɟڂ˪ͽɂʎڂ˪́̿ɟڂ̵̿́ɎͽɂͮʡΞɟհ ΢ʎʡɂʎڂʡ͝ڂͮʎɟڂ̵̵́́͝ʡͮɟڂ́ɿڂ΢ʎǵͮڂ˪ǵ˱ΰڂ̵ɟ̵́ˍɟڂȻɟˍʡɟΞɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɂǵ˱ ǵɂʎʡɟΞɟձ ĩ́΢հڂɎ́˱՟ͮڂʄɟͮڂ˪ɟڂ΢̿́˱ʄձڂÄ՟˪ڂ˱́ͮڂ͝ǵΰʡ˱ʄڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ΢ʡˍˍڂ͝ʡ˪̵ˍʡɿΰ ɂ́˪̵ˍɟΫڂɎ́˪ǵʡ˱ڂ̵̿́Ȼˍɟ˪͝ձڂH́˪̵ˍɟΫڂ̵̿́ʽɟɂͮ͝ڂ΢ʡˍˍڂͮǵ˅ɟڂˍ́ͮ͝ڂ́ɿڂͮʡ˪ɟڂǵ˱Ɏ ̿ɟ́͝ͽ̿ɂɟ͝հڂ΢ʡͮʎڂ́̿ڂ΢ʡͮʎ́ͽͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձڂ^Ξɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ͝ʡ˪̵ˍʡɿʡɟ͝ڂ́͝˪ɟ ̵̿́Ȼˍɟ˪͝ڂ΢ʡͮʎʡ˱ڂͮʎ́͝ɟڂ̵̿́ʽɟɂͮ͝հڂǵ˱Ɏڂ˪ǵ˅ɟ͝ڂ́ͮʎɟ̿͝ڂǵڂˍʡͮͮˍɟڂʎǵ̿Ɏɟ̿ձ


Ԇԍ @ͽͮڂ̿ɟ˪ɟ˪Ȼɟ̿հڂÄ՟˪ڂ˱́ͮڂͮ̿ΰʡ˱ʄڂͮ́ڂ˪ǵ˅ɟڂǵ˱ΰڂɂ́˱ɂˍͽ͝ʡ́˱͝ڂǵȻ́ͽͮڂͮʎɟڂͮ́ͮǵˍڂɂ́ͮ͝ ́ɿڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ́̿ڂ˱́ͮձڂÄڂ́˱ˍΰڂ΢ǵ˱ͮڂ̵ɟ̵́ˍɟڂͮ́ڂ̿ɟǵˍʡ͝ɟڂͮʎǵͮڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂʡ˱ڂʡͮ͝ɟˍɿڂɎ́ɟ͝˱՟ͮڂʎǵΞɟڂͮ́ڂȻɟڂɟΫͮ̿ɟ˪ɟˍΰڂɂ́˪̵ˍɟΫհڂǵ˱Ɏڂ˪ʡʄʎͮڂʡ˱ɎɟɟɎ ȻɟڂǵڂȻɟͮͮɟ̿ڂ́͝ˍͽͮʡ́˱ڂɿ́̿ڂ́͝˪ɟڂ̵̿́ʽɟɂͮ͝հڂɟΞɟ˱ڂ΢ʎɟ˱ڂͮʎɟΰڂǵ̿ɟڂ̿ɟˍǵͮʡΞɟˍΰڂ͝˪ǵˍˍ ́˱ɟ͝ձ ̿ɟʄڂǓ́ͽ˱ʄհڂͮʎɟڂ́˱ɟڂ΢ʎ́ڂɂǵ˪ɟڂͽ̵ڂ΢ʡͮʎڂͮʎɟڂͮɟ̿˪ڂգɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄդڂ˪́̿ɟ ͮʎǵ˱ڂͮɟ˱ڂΰɟǵ̿͝ڂǵʄ́հڂ͝ǵʡɎڂͮʎǵͮڂʡɿڂΰ́ͽ̿ڂͮ͝ǵ̿ͮʡ˱ʄڂ̵́ʡ˱ͮڂɿ́̿ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂǵ ɿ̿ǵ˪ɟ΢́̿˅հڂΰ́ͽ՟̿ɟڂɎ́ʡ˱ʄڂʡͮڂ΢̿́˱ʄձڂÄͮ՟͝ڂǵڂͮ͝ǵͮɟڂ́ɿڂ˪ʡ˱Ɏڂɿʡ̿ͮ͝հڂ΢ʡͮʎ́ͽͮ ˱ɟɟɎʡ˱ʄڂǵ˱ΰڂʡ˱ɿ̿ǵͮ̿͝ͽɂͮͽ̿ɟձڂÄڂʎ̵́ɟڂͮʎǵͮڂ˪́̿ɟڂɎɟΞɟˍ̵́ɟ̿͝ڂɂǵ˱ڂ͝ɟɟڂʡͮڂͮʎʡ͝ ΢ǵΰհڂͮʎǵͮڂͮʎɟΰڂ̿ɟ˪́Ξɟڂͮʎɟڂ˪ɟ˱ͮǵˍڂˍǵΰɟ̿ڂ́ɿڂɂ́˪̵ˍɟΫʡͮΰڂǵͮڂɿʡ̿ͮ͝ڂǵ˱Ɏڂ́˱ˍΰڂǵɎɎ ʡͮڂȻǵɂ˅ڂ΢ʎɟ˱ڂǵɂͮͽǵˍˍΰڂ˱ɟɟɎɟɎձڂǓ́ͽڂɂǵ˱ڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂͮ́Ɏǵΰ ΢ʡͮʎ́ͽͮڂǵ˱ΰڂ̵͝ɟɂʡǵˍڂɿ̿ǵ˪ɟ΢́̿˅հڂǵ˱Ɏڂʡͮڂ˪ʡʄʎͮڂʡ˪̵̿́Ξɟڂΰ́ͽ̿ڂ΢́̿˅ɿˍ́΢ձ Ǔ́ͽ՟ˍˍڂ˱́ͮʡɂɟڂͮʎǵͮڂͮʎʡ͝ڂȻ́́˅ڂ΢́˱՟ͮڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂǵˍˍڂͮʎ́͝ɟڂɂ́˪̵ˍɟΫڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂ̵ǵͮͮɟ̿˱͝ڂΰ́ͽڂ˪ʡʄʎͮڂʎǵΞɟڂʎɟǵ̿ɎڂǵȻ́ͽͮڂȻɟɿ́̿ɟհڂǵ˱Ɏڂͮʎǵͮڂ˪ʡʄʎͮ ʎǵΞɟڂ˪ǵɎɟڂΰ́ͽڂͮǵ˅ɟڂǵڂͮ͝ɟ̵ڂȻǵɂ˅ڂɿ̿́˪ڂʡͮձڂÄ˱ͮ͝ɟǵɎհڂ΢ɟ՟̿ɟڂͮ͝ǵ̿ͮʡ˱ʄڂ΢ʡͮʎڂͮʎɟ Ξɟ̿ΰڂɟ͝͝ɟ˱ɂɟڂ́ɿڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂǵ˱Ɏڂˍ́́˅ʡ˱ʄڂǵͮڂͮʎɟڂ΢́̿ˍɎڂɿ̿́˪ڂǵ˱ڂɟΞɟ˱ͮ ́͝ͽ̿ɂɟɎڂ̵ɟ̵̿͝ɟɂͮʡΞɟձڂľ˱ˍΰڂ΢ʎɟ˱ڂ΢ɟ՟Ξɟڂʄ́ͮڂͮʎ́͝ɟڂɿͽ˱Ɏǵ˪ɟ˱ͮǵˍڂȻǵ͝ʡɂ͝ Ɏ́΢˱հڂ΢ɟ՟ˍˍڂͮ͝ǵ̿ͮڂ΢́̿̿ΰʡ˱ʄڂǵȻ́ͽͮڂǵ̵̵ˍΰʡ˱ʄڂ̵ǵͮͮɟ̿˱͝ڂǵ˱Ɏڂ̵̿ʡ˱ɂʡ̵ˍɟ͝ڂͮ́ڂ́͝ˍΞɟ ɂ́˪̵ˍɟΫڂ̵̿́Ȼˍɟ˪͝ձ


ԆԎ Ä˱ڂͮʎɟڂɿʡ̿ͮ͝ڂ̵ǵ̿ͮڂ́ɿڂͮʎʡ͝ڂȻ́́˅հڂ΢ɟ՟ˍˍڂɿ́ɂͽ͝ڂ́˱ ǵˍˍڂͮʎɟڂȻǵ͝ʡɂڂȻͽʡˍɎʡ˱ʄڂȻˍ́ɂ˅͝ڂ̿ɟ̻ͽʡ̿ɟɎڂͮ́ ͮ͝ǵ̿ͮڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձڂǆɟ՟ˍˍڂɂ́Ξɟ̿ڂͮʎɟ ˪ʡ˱Ɏ͝ɟͮڂȻɟʎʡ˱ɎڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂɎɟ͝ʡʄ˱հ ɟΞɟ˱ͮ͝ڂǵ˱ɎڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝մڂ̵̿́ʽɟɂͮ́̿͝հڂɟΞɟ˱ͮ ̻ͽɟ̿ʡɟ͝հڂ̿ɟǵɂͮ́̿͝ڂԲ́̿ڂ̵́ˍʡɂʡɟ͝Գհڂǵ˱Ɏ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ձ Ɨʎʡ͝ڂ̵ǵ̿ͮڂ΢ʡˍˍڂˍǵΰڂͮʎɟڂɿ́ͽ˱Ɏǵͮʡ́˱ڂͮʎǵͮڂ΢ɟڂɂǵ˱ ȻͽʡˍɎڂͽ̵́˱ڂˍǵͮɟ̿ڂʡ˱ڂͮʎʡ͝ڂȻ́́˅հڂ΢ʎɟ̿ɟڂ΢ɟڂ΢ʡˍˍ ˍɟǵ̿˱ڂǵȻ́ͽͮڂɂ́˪̵ˍɟΫڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄ ̵ǵͮͮɟ̿˱͝ձ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ Ԇԏ Äڂ́˱ɂɟڂʎǵɎڂǵ˱ڂǵ̿ʄͽ˪ɟ˱ͮڂ΢ʡͮʎڂ́˱ɟڂ́ɿڂ˪ΰڂɂ́ˍˍɟǵʄͽɟ͝ڂǵȻ́ͽͮڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ ͝ΰͮ͝ɟ˪͝ձڂÄڂͮ́ˍɎڂʎʡ˪ڂÄڂɎʡɎ˱՟ͮڂˍʡ˅ɟڂ΢́̿˅ʡ˱ʄڂ΢ʡͮʎڂɟΞɟ˱ͮ͝ڂȻɟɂǵͽ͝ɟڂͮʎɟΰڂǵ̿ɟڂǵ˱ ʡ˪̵ˍʡɂʡͮڂ΢ǵΰڂ́ɿڂ̵̿́ʄ̿ǵ˪˪ʡ˱ʄձڂ ɟڂͽ˱Ɏɟ̿ͮ́́͝Ɏڂ˪ΰڂ̵́ʡ˱ͮڂ́ɿڂΞʡɟ΢ڂȻͽͮڂͮ͝ʡˍˍڂͮ́ˍɎ ˪ɟڂʡͮڂ΢ǵ͝ڂ΢́̿ͮʎڂˍ́́˅ʡ˱ʄڂʡ˱ͮ́ڂʡͮձ ġΰڂ̵̿́Ȼˍɟ˪ڂ΢ʡͮʎڂɟΞɟ˱ͮڂɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪͝ڂ΢ǵ͝ڂͮʎǵͮڂ΢ʎɟ˱ɟΞɟ̿ڂΰ́ͽ՟ɎڂɎʡ̵͝ǵͮɂʎ ǵ˱ڂɟΞɟ˱ͮհڂΰ́ͽڂ΢ɟ̿ɟ˱՟ͮڂǵȻˍɟڂͮ́ڂ͝ɟɟڂ̿ʡʄʎͮڂ́˱ڂͮʎǵͮڂ̵́ͮ͝ڂ΢ʎǵͮڂ΢́ͽˍɎڂʎǵ̵̵ɟ˱ ˱ɟΫͮձڂƗǵ˅ɟڂͮʎʡ͝ڂɟΫǵ˪̵ˍɟմ Ɖʡ˱ɂɟڂ́˱ɟڂɟΞɟ˱ͮڂɂǵ˱ڂȻɟڂʎǵ˱ɎˍɟɎڂȻΰڂ˪ͽˍͮʡ̵ˍɟڂˍʡͮ͝ɟ˱ɟ̿͝հڂΰ́ͽ՟ɎڂʎǵΞɟڂͮ́ڂˍ́́˅ ͽ̵ڂǵˍˍڂɂ́˱͝ͽ˪ɟ̿͝ڂ́ɿڂͮʎǵͮڂɟΞɟ˱ͮڂʡɿڂΰ́ͽڂ΢ǵ˱ͮɟɎڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂ΢ʎǵͮڂɟΫǵɂͮˍΰ ʎǵ̵̵ɟ˱͝ڂ΢ʎɟ˱ɟΞɟ̿ڂ ڂʡ͝ڂɎʡ̵͝ǵͮɂʎɟɎձڂġǵΰȻɟڂͮʎɟ̿ɟ՟͝ڂǵ ˍʡͮ͝ɟ˱ɟ̿ڂͮʎǵͮڂ͝ɟ˱Ɏ͝ڂǵڂ˪ǵʡˍڂͮ́ڂͮʎɟڂɂͽͮ́͝˪ɟ̿հڂ˪ǵΰȻɟڂǵ˱ڂʡ˱Ξ́ʡɂɟڂŴSڂʡ͝ ʄɟ˱ɟ̿ǵͮɟɎհڂ́̿ڂ˪ǵΰȻɟڂͮʎɟڂʡ˱Ξɟ˱ͮ́̿ΰڂ́ɿڂͮʎɟڂ̵̿́Ɏͽɂͮ͝ڂǵɎɎɟɎڂͮ́ڂΰ́ͽ̿ڂɂǵ̿ͮڂʡ͝ ɂʎǵ˱ʄɟɎձڂƗʎɟ̿ɟ՟͝ڂ˱́ڂ΢ǵΰڂͮ́ڂͮɟˍˍڂ΢ʎǵͮڂɟΫǵɂͮˍΰڂ΢ʡˍˍڂʎǵ̵̵ɟ˱ڂ΢ʡͮʎ́ͽͮڂ˅˱́΢ʡ˱ʄ ǵ˱Ɏڂʡ˱̵͝ɟɂͮʡ˱ʄڂǵˍˍڂˍʡͮ͝ɟ˱ɟ̿͝ڂɿ́̿ڂ͝ͽɂʎڂǵ˱ڂɟΞɟ˱ͮձ Äͮ՟͝ڂǵڂɂͽ˪Ȼɟ̿́͝˪ɟڂ΢ǵΰڂ́ɿڂ̵̿́ʄ̿ǵ˪˪ʡ˱ʄڂՌڂ́̿ڂ́͝ڂÄڂͮʎ́ͽʄʎͮձ Ä̿́˱ʡɂǵˍˍΰհڂʡͮ՟͝ڂɟΫǵɂͮˍΰڂͮʎɟڂʡ˱Ɏʡ̿ɟɂͮڂ˱ǵͮͽ̿ɟڂ́ɿڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪͝ڂͮʎǵͮ ̵́ɟ˱͝ڂͽ̵ڂǵڂ΢́̿ˍɎڂ́ɿڂ̵́͝͝ʡȻʡˍʡͮʡɟ͝ձڂƗʎǵͮ՟͝ڂ́ɿͮɟ˱ڂͮʎɟڂɂǵ͝ɟڂʡ˱ڂ̵̿́ʄ̿ǵ˪˪ʡ˱ʄձ Ɨʎɟڂ˪́̿ɟڂɿˍɟΫʡȻʡˍʡͮΰڂ̿ɟ̻ͽʡ̿ɟɎհڂͮʎɟڂ˪́̿ɟڂɂ́˪̵ˍɟΫڂͮʎɟڂ́͝ˍͽͮʡ́˱ձ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԆԐ Ėɟͮ՟͝ڂͮ͝ǵ̿ͮڂȻΰڂɟΫ̵ˍ́̿ʡ˱ʄڂͮʎǵͮڂ́˱ɟڂˍʡ˱ɟڂ́ɿڂɂ́Ɏɟڂʡ˱ڂɎɟ̵ͮʎմڂգɂʎɟɂ˅ʡ˱ʄڂ́ͽͮڂǵ ɂǵ̿ͮդնڂ΢ɟ՟ˍˍڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂǵڂ˱́̿˪ǵˍڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂǵ˱Ɏڂ΢́̿˅ڂ́ͽ̿ڂ΢ǵΰڂͮ́΢ǵ̿Ɏ͝ ǵ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ́˱ɟհڂɎʡ͝ɂͽ͝͝ʡ˱ʄڂͮʎɟڂ̵̿́͝ڂǵ˱Ɏڂɂ́˱͝ڂǵˍ́˱ʄڂͮʎɟڂ΢ǵΰձڂĖɟͮ՟͝ ͝ǵΰڂգɂʎɟɂ˅ʡ˱ʄڂ́ͽͮڂǵڂɂǵ̿ͮդڂʎǵ͝ڂͮ΢́ڂ͝ʡɎɟڂɟɿɿɟɂͮ͝մ Ɨʎɟڂ̵̿́Ɏͽɂͮڂʡ˱Ξɟ˱ͮ́̿ΰڂʡ͝ڂͽ̵ɎǵͮɟɎ ˱ڂʡ˱Ξ́ʡɂɟڂŴSڂʡ͝ڂ͝ɟ˱ͮڂͮ́ڂͮʎɟڂɂͽͮ́͝˪ɟ̿ ľ˱ɟڂ΢ǵΰڂ́ɿڂɎɟ͝ʡʄ˱ʡ˱ʄڂͮʎɟڂɂʎɟɂ˅́ͽͮڂɿˍ́΢ڂ΢́ͽˍɎڂȻɟڂͮ́ڂ˪ǵ˅ɟڂ͝ɟ̵ǵ̿ǵͮɟ ɿͽ˱ɂͮʡ́˱͝ڂ́̿ڂɂˍǵ͝͝ɟ͝ڂɿ́̿ڂɟǵɂʎڂͮ͝ɟ̵ڂ́ɿڂͮʎǵͮڂ̵̿́ɂɟ͝͝ڂǵ˱ɎڂȻ̿ʡ˱ʄڂͮʎɟ˪ ͮ́ʄɟͮʎɟ̿ڂʡ˱ڂǵڂɂˍǵ͝͝ڂɎɟɎʡɂǵͮɟɎڂͮ́ڂգɂʎɟɂ˅ʡ˱ʄڂ́ͽͮڂǵڂɂǵ̿ͮդձڂÄڂˍʡ˅ɟڂͮ́ڂͮ͝ǵ̿ͮڂɿ̿́˪ ͮʎɟڂʡ˱͝ʡɎɟڂ́ͽͮڂʡ˱ڂ͝ͽɂʎڂɂǵ͝ɟ͝ڂǵ˱Ɏڂ΢́̿˅ڂ˪ΰڂ΢ǵΰڂͽ̵ձ ́̿ڂɟΫǵ˪̵ˍɟհڂ΢ɟڂɂ́ͽˍɎڂ˪ǵ˅ɟڂ́˱ɟڂɂˍǵ͝͝ڂͮʎǵͮ՟͝ڂ̿ɟ̵́͝˱͝ʡȻˍɟڂɿ́̿ڂͽ̵Ɏǵͮʡ˱ʄڂͮʎɟ ʡ˱Ξɟ˱ͮ́̿ΰմ Վ Վ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԅ ˱Ɏڂǵ˱́ͮʎɟ̿ڂɂˍǵ͝͝ڂͮʎǵͮ՟͝ڂ̿ɟ̵́͝˱͝ʡȻˍɟڂɿ́̿ڂ͝ɟ˱Ɏʡ˱ʄڂͮʎɟڂʡ˱Ξ́ʡɂɟڂͮ́ڂͮʎɟ ɂͽͮ́͝˪ɟ̿մ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԆ ʡ˱ǵˍˍΰհڂ΢ɟڂɂǵ˱ڂȻͽ˱Ɏˍɟڂͮʎɟ˪ڂͮ́ʄɟͮʎɟ̿ڂʡ˱ڂǵڂɂˍǵ͝͝ڂͮʎǵͮ՟͝ڂ̿ɟ̵́͝˱͝ʡȻˍɟڂɿ́̿ գɂʎɟɂ˅ʡ˱ʄڂ́ͽͮڂͮʎɟڂɂǵ̿ͮդմ Äڂ̵̿ɟɿɟ̿ڂͮ́ڂ̵͝ˍʡͮڂͮʎʡ͝ڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂʡ˱ͮ́ڂ͝ɟ̵ǵ̿ǵͮɟڂɂˍǵ͝͝ɟ͝ڂǵ˱Ɏڂʡ˱ʽɟɂͮڂͮʎɟ˪ ͽ͝ʡ˱ʄڂĖǵ̿ǵΞɟˍ՟͝ڂǵͽͮ́΢ʡ̿ʡ˱ʄڂȻɟɂǵͽ͝ɟڂǵ˱ڂɟΫǵ˪̵ˍɟڂˍʡ˅ɟڂͮʎʡ͝ڂ́˱ɟڂͮɟ˱Ɏ͝ڂͮ́ڂȻɟ ˍǵ̿ʄɟ̿ڂǵ˱Ɏڂ˪́̿ɟڂɂ́˪̵ˍɟΫڂʡ˱ڂ̿ɟǵˍʡͮΰձڂÄɿڂ΢ɟڂ˅ɟɟ̵ڂǵˍˍڂɂ́Ɏɟڂʡ˱ڂ́˱ɟڂɂˍǵ͝͝հڂͮʎǵͮ ɂˍǵ͝͝ڂ΢ʡˍˍڂʄ̿́΢ڂˍǵ̿ʄɟ̿ڂǵ˱Ɏڂˍǵ̿ʄɟ̿հڂ˪ǵ˅ʡ˱ʄڂʡͮڂ˪́̿ɟڂɎʡɿɿʡɂͽˍͮڂͮ́ڂͮɟͮ͝հڂȻͽͮڂǵˍ́͝ ˪́̿ɟڂ̵̿́˱ɟڂͮ́ڂȻͽʄ͝ڂʡɿڂ΢ɟ՟Ɏڂ˱ɟɟɎڂͮ́ڂɂʎǵ˱ʄɟڂ́͝˪ɟͮʎʡ˱ʄڂʡ˱ڂʡͮձ ÄڂɎɟ͝ɂ̿ʡȻɟɎڂͮʎʡ͝ڂɂ́˱ɂɟ̵ͮڂȻɟɿ́̿ɟڂʡ˱ڂĖǵ̿ǵΞɟˍڂ@ɟΰ́˱ɎڂHżƣSڂǵ˱ɎڂɂǵˍˍɟɎڂͮʎɟ˪ ǵɂͮʡ́˱͝մڂɂˍǵ͝͝ɟ͝ڂͮʎǵͮڂɎ́ڂ́͝˪ɟͮʎʡ˱ʄڂȻͽ͝ʡ˱ɟ͝͝Ո̿ɟˍǵͮɟɎձ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԇ Ɨʎɟ̿ɟ՟͝ڂǵڂ̵̿́Ȼˍɟ˪ڂ΢ʡͮʎڂǵɂͮʡ́˱͝հڂͮʎ́ͽʄʎմڂʽͽͮ͝ڂˍʡ˅ɟڂ̵ͽͮͮʡ˱ʄڂǵˍˍڂɂ́Ɏɟڂʡ˱ڂǵ ͝ʡ˱ʄˍɟڂɂˍǵ͝͝հڂǵɂͮʡ́˱͝ڂɂ́˪̵́͝ɟɎڂ́ͽͮڂ́ɿڂ́ͮʎɟ̿ڂǵɂͮʡ́˱͝ڂɂǵ˱ڂʄ̿́΢ڂ̻ͽʡͮɟڂˍǵ̿ʄɟ ǵ͝ڂ΢ɟˍˍհڂȻͽͮڂ΢ʡͮʎ́ͽͮڂǵ˱ΰ́˱ɟڂ˅˱́΢ʡ˱ʄձڂÄɿڂ΢ɟ՟̿ɟڂ˱́ͮڂɂǵ̿ɟɿͽˍհڂͮʎɟ̿ɟ՟͝ڂͮʎɟ ̵́͝͝ʡȻʡˍʡͮΰڂ́ɿڂɟ˱Ɏʡ˱ʄڂͽ̵ڂ΢ʡͮʎڂǵڂɎɟɟ̵ڂɎɟ̵ɟ˱Ɏɟ˱ɂΰڂɂʎǵʡ˱ڂͮʎǵͮ՟͝ڂΞɟ̿ΰڂʎǵ̿Ɏڂͮ́ ˪ǵʡ˱ͮǵʡ˱ձڂ^Ξɟ˱ڂʡ˱ڂ́ͽ̿ڂɂͽ̿̿ɟ˱ͮڂɟΫǵ˪̵ˍɟհڂ΢ɟ՟̿ɟڂǵˍ̿ɟǵɎΰڂ̵ͽ͝ʎʡ˱ʄڂͮʎɟڂˍʡ˪ʡͮ͝ձ Ėɟͮ՟͝ڂΞʡ͝ͽǵˍʡ͝ɟڂͮʎɟڂɎɟ̵ɟ˱Ɏɟ˱ɂΰڂͮ̿ɟɟմ ÄڂɎʡɎ˱՟ͮڂ͝ʎ́΢ڂͮʎɟڂɂ́Ɏɟڂ́ɿڂͮʎɟڂ ڂǵɂͮʡ́˱հڂȻͽͮڂΰ́ͽڂɂǵ˱ڂʡ˪ǵʄʡ˱ɟ ʎ́΢ڂʡͮڂͽ͝ɟ͝ڂǵ˱ڂɟΫͮɟ̿˱ǵˍڂŴSڂʄɟ˱ɟ̿ǵͮ́̿ڂˍʡȻ̿ǵ̿ΰڂͮ́ڂɂ́˱Ξɟ̿ͮհڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂǵ˱ ƗġĖڂͮɟ˪̵ˍǵͮɟڂͮ́ڂǵڂŴSձ ^Ξɟ˱ڂ΢ʡͮʎڂͮʎʡ͝ڂ͝ʡ˪̵ˍʡɿʡɟɎڂɟΫǵ˪̵ˍɟհڂ΢ɟ՟̿ɟڂǵˍ̿ɟǵɎΰڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂǵڂɿ́ͽ̿ڂˍɟΞɟˍՈ Ɏɟɟ̵ڂɎɟ̵ɟ˱Ɏɟ˱ɂΰڂɂʎǵʡ˱ձڂĩ́΢ڂˍɟͮڂ˪ɟڂ͝ʎ́΢ڂΰ́ͽڂǵڂ̿ɟǵˍՈˍʡɿɟڂɟΫǵ˪̵ˍɟմڂͮʎʡ͝ڂʡ͝ ǵڂԲ͝ˍʡʄʎͮˍΰڂ͝ʡ˪̵ˍʡɿʡɟɎԳڂɎɟ̵ɟ˱Ɏɟ˱ɂΰڂͮ̿ɟɟڂ́ɿڂǵڂɂˍǵ͝͝ڂʡ˱ڂǵڂ̵̿́ʽɟɂͮڂÄڂ΢́̿˅ɟɎڂ́˱ ʡ˱ڂͮʎɟڂ̵ǵͮ͝մ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԉ Ɨʎɟڂʄ́ǵˍڂ́ɿڂǵˍˍڂͮʎʡ͝ڂɂ́Ɏɟڂʡ͝ڂͮ́ڂͮ́̿͝ɟڂǵ˱ڂʡ˱Ξ́ʡɂɟڂʡ˱ڂͮʎɟڂɎǵͮǵȻǵ͝ɟհ ǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ˍΰڂɂ̿ɟǵͮɟڂǵڂ̵ǵΰ˪ɟ˱ͮڂΞʡǵڂǵ˱ڂɟΫͮɟ̿˱ǵˍڂ̵ǵΰ˪ɟ˱ͮڂ̵̿́ΞʡɎɟ̿հڂǵ˱Ɏ ͝ɟ˱Ɏڂǵڂɂͽͮ́͝˪ڂ˪ǵʡˍڂ΢ʡͮʎڂͮʎɟڂ̵ǵΰ˪ɟ˱ͮڂˍʡ˱˅ڂͮ́ڂͮʎɟڂɂͽͮ́͝˪ɟ̿ڂΞʡǵڂġǵ˱Ɏ̿ʡˍˍձ Ǔ́ͽڂ΢́ͽˍɎڂ˱ɟΞɟ̿ڂ΢̿ʡͮɟڂɂ́Ɏɟڂͮʎǵͮ՟͝ڂ˱ɟͮ͝ɟɎڂ͝ɟΞɟ˱ڂˍɟΞɟˍ͝ڂɎɟɟ̵հڂȻͽͮڂȻɟɂǵͽ͝ɟ ɂˍǵ͝͝ɟ͝ڂǵ̿ɟڂʡ˱ʽɟɂͮɟɎڂʡ˱ڂͮʎʡ͝ڂɟΫǵ˪̵ˍɟհڂͮʎɟʡ̿ڂ˱ɟͮ͝ɟɎڂɎɟ̵ɟ˱Ɏɟ˱ɂʡɟ͝ڂǵ̿ɟ ʎʡɎɎɟ˱ڂɿ̿́˪ڂ͝ʡʄʎͮڂͽ˱ˍɟ͝͝ڂΰ́ͽڂͮ͝ǵ̿ͮڂˍ́́˅ʡ˱ʄڂɿ́̿ڂͮʎɟ˪ձڂľ˱ڂ̵ͮ́ڂ́ɿڂͮʎǵͮհڂͮʎɟ͝ɟ ǵɂͮʡ́˱͝ڂǵ̿ɟڂΞɟ̿ΰڂ˪ͽɂʎڂʎǵ̿ɎՈ΢ʡ̿ɟɎڂͮ́ʄɟͮʎɟ̿ձڂ^Ξɟ˱ڂͮʎ́ͽʄʎڂͮʎɟڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰ ʡ͝ڂ̵͝ˍʡͮڂȻɟͮ΢ɟɟ˱ڂɂˍǵ͝͝ɟ͝հڂʡͮ՟͝ڂͮ͝ʡˍˍڂ́˱ɟڂȻˍ́Ȼڂ́ɿڂͮʡʄʎͮˍΰڂ˅˱ʡͮڂɂ́Ɏɟհڂˍ́́˅ʡ˱ʄڂǵͮڂʡͮ ɿ̿́˪ڂͮʎɟڂ́ͽͮ͝ʡɎɟձ Ɖɟɟʡ˱ʄڂǵڂɎɟ̵ɟ˱Ɏɟ˱ɂΰڂʄ̿ǵ̵ʎڂˍʡ˅ɟڂͮʎʡ͝ڂ˪ǵɎɟڂ˪ɟڂͮʎʡ˱˅ڂǵȻ́ͽͮڂͮʎɟڂˍʡ˪ʡͮǵͮʡ́˱͝ ́ɿڂ΢ʎǵͮڂÄڂɂ́˱͝ʡɎɟ̿ɟɎڂͮʎɟڂգ͝ʡ˪̵ˍɟ̿ڂǵ̵̵̿́ǵɂʎդձڂƉͽɎɎɟ˱ˍΰڂͮʎɟڂʡ˱Ɏʡ̿ɟɂͮ˱ɟ͝͝ڂ́ɿ ɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪͝ڂ́ɿɿɟ̿ɟɎڂǵڂˍ́ͮڂ́ɿڂ̵́͝͝ʡȻʡˍʡͮʡɟ͝ձڂÄɿڂ΢ɟڂɎ́˱՟ͮڂ˱ɟɟɎڂͮ́ ΢́̿̿ΰڂǵȻ́ͽͮڂ˪ʡɂ̿́Ո˪ǵ˱ǵʄʡ˱ʄڂͮʎɟڂ˱ɟΫͮڂͮ͝ɟ̵͝ڂʡ˱ڂͮʎɟڂ̵̿́ʄ̿ǵ˪ڂɿˍ́΢հڂ΢ɟ՟Ɏ ʎǵΞɟڂˍ́ͮ͝ڂ˪́̿ɟڂɿˍɟΫʡȻʡˍʡͮΰհڂǵ˱Ɏڂ΢ɟ՟Ɏڂǵˍ́͝ڂ΢̿ʡͮɟڂ˪́̿ɟڂ͝ͽͮ͝ǵʡ˱ǵȻˍɟڂɂ́Ɏɟձ Ɖ́ڂˍɟͮ՟͝ڂ̿ɟͮʎʡ˱˅ڂͮʎɟڂɎɟ͝ʡʄ˱մڂ΢ʎǵͮڂʡɿڂգɂʎɟɂ˅ʡ˱ʄڂ́ͽͮڂǵڂɂǵ̿ͮդڂʡ͝ڂǵ˱ڂɟΞɟ˱ͮ ΢ʎɟ̿ɟǵ͝ڂ˪ǵ˱ΰڂ̵ʡɟɂɟ͝ڂǵ͝ڂ΢ɟ՟Ɏڂ΢ǵ˱ͮڂɂ́ͽˍɎڂʎ́́˅ڂʡ˱ͮ́ڂʡͮԬڂÄ˱ͮ͝ɟǵɎڂ́ɿ ˪ʡɂ̿́˪ǵ˱ǵʄʡ˱ʄڂǵˍˍڂͮʎɟڂͮ͝ɟ̵͝ڂͮʎǵͮڂɂ́˪ɟڂ΢ʡͮʎڂ́ͽ̿ڂʡ˱Ξ́ʡɂɟڂɿˍ́΢հڂ΢ɟڂɂǵ˱ ̿ɟʄʡͮ͝ɟ̿ڂ́ͽ̿ڂգǵɂͮʡ́˱͝դڂǵ͝ڂɟΞɟ˱ͮڂʎǵ˱Ɏˍɟ̿͝ڂʡ˱ͮ͝ɟǵɎձ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԊ ǆʡͮʎڂǵڂˍʡͮͮˍɟڂ̿ɟɿǵɂͮ́̿ʡ˱ʄհڂ́ͽ̿ڂ ڂǵɂͮʡ́˱ڂˍ́́˅͝ڂˍʡ˅ɟڂͮʎʡ͝մ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԋ ˱Ɏڂͮʎʡ͝ڂʡ͝ڂͮʎɟڂ ڂǵɂͮʡ́˱հڂ˱́΢ڂˍʡΞʡ˱ʄڂʡ˱ڂͮʎɟڂ ˱ǵ˪ɟ̵͝ǵɂɟմ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԍ Äͮڂ˪ʡʄʎͮڂ͝ɟɟ˪ڂˍʡ˅ɟڂ΢ɟ՟Ξɟڂ́˱ˍΰڂǵɎɎɟɎڂɂ́ɎɟհڂȻͽͮڂ˅ɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂͮʎǵͮڂ́ͽ̿ ڂǵɂͮʡ́˱ڂɂǵ˱ڂ˱́΢ڂȻɟڂ΢̿ʡͮͮɟ˱ڂˍʡ˅ɟڂ́͝մ @ͽͮڂȻɟ͝ʡɎɟ͝ڂ˪́Ξʡ˱ʄڂɂ́Ɏɟڂǵ̿́ͽ˱Ɏհڂ΢ʎǵͮڂʎǵΞɟڂ΢ɟڂʄǵʡ˱ɟɎԬڂǆɟˍˍհڂˍɟͮ՟͝ڂˍ́́˅ڂǵͮ ́ͽ̿ڂ͝ɂʎɟ˪ǵڂ́˱ɂɟڂǵʄǵʡ˱մ


Ԇձڂ^Ξɟ˱ͮڂS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱ ԇԎ ǆɟڂɎ́˱՟ͮڂ˱ɟɟɎڂͮ́ڂ΢́̿̿ΰڂǵȻ́ͽͮڂͮʎɟڂ̵͝ɟɂʡɿʡɂڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂʡ˱ڂǵ˱ΰڂʄʡΞɟ˱ڂ̵ǵ̿ͮ ́ɿڂ́ͽ̿ڂɂ́Ɏɟհڂǵ˱ɎڂͮʎǵͮڂʄʡΞɟ͝ڂͽ͝ڂˍ́ͮ͝ڂ́ɿڂɿ̿ɟɟɎ́˪ձڂǆʎǵͮڂ΢ɟ՟ΞɟڂɎʡ͝ɂͽ͝͝ɟɎڂʡ˱ ͮʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂʡ͝ڂͮʎɟڂɿ́ͽ˱Ɏǵͮʡ́˱ڂɿ́̿ڂ˪ǵ˱ΰڂ̵̿ʡ˱ɂʡ̵ˍɟ͝ڂͮ́ڂɂ́˪ɟձڂ˱ڂɟΞɟ˱ͮՈ Ɏ̿ʡΞɟ˱ڂǵ̿ɂʎʡͮɟɂͮͽ̿ɟڂ΢ʡˍˍڂʄʡΞɟڂͽ͝ڂɿ̿ɟɟɎ́˪ڂǵ˱ɎڂɿˍɟΫʡȻʡˍʡͮΰձڂÄͮڂ΢ʡˍˍڂ˪ǵ˅ɟڂ΢ʎǵͮ ͝ɟɟ˪͝ڂˍʡ˅ɟڂɂ́˪̵ˍɟΫڂ̵̿́Ȼˍɟ˪͝ڂͮ̿ʡΞʡǵˍڂͮ́ڂ́͝ˍΞɟհڂʡͮڂ΢ʡˍˍڂǵˍˍ́΢ڂͽ͝ڂͮ́ڂ˱ǵͮͽ̿ǵˍˍΰ ͝ɂǵˍɟڂ́ͽ̿ڂ̵̿́ʽɟɂͮڂǵ˱Ɏڂ˪́̿ɟձڂˍˍڂ́ɿڂͮʎʡ͝ڂȻͽʡˍͮڂͽ̵́˱ڂͮʎɟڂ͝ʡ˪̵ˍɟڂ̵̿ʡ˱ɂʡ̵ˍɟڂ́ɿ ɟΞɟ˱ͮ͝ձ @ɟɿ́̿ɟڂ΢ɟڂɎʡ͝ɂͽ͝͝ڂǵˍˍڂͮʎ́͝ɟڂ̵́͝͝ʡȻʡˍʡͮʡɟ͝հڂ΢ɟڂ˱ɟɟɎڂͮ́ڂͮǵˍ˅ڂǵȻ́ͽͮڂͮʎɟڂͮ΢́ ˅ɟΰڂǵ̵͝ɟɂͮ͝ڂ́ɿڂ́ͽ̿ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪մڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂǵ˱ɎڂɟΞɟ˱ͮ͝ ͮʎɟ˪͝ɟˍΞɟ͝ձڂƗʎ́͝ɟڂǵ̿ɟڂͮʎɟڂ̵ͮ́ʡɂ͝ڂɿ́̿ڂͮʎɟڂɿ́ˍˍ́΢ʡ˱ʄڂͮ΢́ڂɂʎǵ̵ͮɟ̿͝ձ


ԇձڂƗʎɟڂ^Ξɟ˱ͮڂ@ͽ͝ ԇԏ @ɟɿ́̿ɟڂˍɟǵ̿˱ʡ˱ʄڂǵȻ́ͽͮڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮ՟͝ڂ̵́͝͝ʡȻˍɟڂ΢ʡͮʎڂǵ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ ͝ΰͮ͝ɟ˪հڂ΢ɟڂ˱ɟɟɎڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂͮʎɟڂͮ΢́ڂ˪́ͮ͝ڂȻǵ͝ʡɂڂɂ́˱ɂɟ̵ͮ͝ڂͮʎǵͮ ͽ˱Ɏɟ̵̿ʡ˱ڂʡͮձڂǆɟ՟ˍˍڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ձ Ɨʎʡ˱˅ڂ́ɿڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂǵ͝ڂͮʎɟڂ̵͝ʡ˱ɟڂ́ɿڂǵ˱ΰڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪ձڂÄͮ՟͝ڂͮʎɟ ɂ́̿ɟڂͮʎǵͮڂ˅˱́΢͝ڂǵȻ́ͽͮڂǵˍˍڂˍʡͮ͝ɟ˱ɟ̿͝ڂǵ˱Ɏڂ΢ʎʡɂʎڂɟΞɟ˱ͮ͝ڂͮʎɟΰڂʎǵ˱Ɏˍɟձ


ԇձڂƗʎɟڂ^Ξɟ˱ͮڂ@ͽ͝ ԇԐ Ä˱ڂʡͮ͝ڂ͝ʡ˪̵ˍɟͮ͝ڂɿ́̿˪հڂǵ˱ڂɟΞɟ˱ͮڂȻͽ͝ڂʡ͝ڂǵڂɂˍǵ͝͝ڂ΢ʡͮʎڂʽͽͮ͝ڂǵڂɿɟ΢ڂˍʡ˱ɟ͝ڂ́ɿڂɂ́Ɏɟմڂʡͮ ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂ΢ʎʡɂʎڂˍʡͮ͝ɟ˱ɟ̿͝ڂǵ̿ɟڂ̿ɟʄʡͮ͝ɟ̿ɟɎڂɿ́̿ڂ΢ʎʡɂʎڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ΢ʡˍˍ ˱́ͮʡɿΰڂͮʎɟ˪ڂɟΞɟ̿ΰڂͮʡ˪ɟڂǵ˱ڂɟΞɟ˱ͮڂʡ͝ڂɎʡ̵͝ǵͮɂʎɟɎձڂÄͮ՟͝ڂ̿ɟǵˍˍΰڂ˱́ͮʎʡ˱ʄڂ˪́̿ɟ ͮʎǵ˱ڂͮʎʡ͝մ Ɨʎʡ͝ڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂʡ͝ڂͮ́́ڂ͝ʡ˪̵ˍɟڂͮ́ڂȻɟڂǵڂ̵̿́Ɏͽɂͮʡ́˱Ո̿ɟǵɎΰڂɟΞɟ˱ͮڂȻͽ͝ձڂ ̿ɟǵˍڂɟΞɟ˱ͮڂȻͽ͝ڂ΢́ͽˍɎڂ̵̿́ȻǵȻˍΰմ ȻɟڂǵȻˍɟڂͮ́ڂʎǵ˱ɎˍɟڂɟΞɟ˱ͮ͝ڂǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ˍΰհ ʎǵΞɟڂ˪ʡɎɎˍɟ΢ǵ̿ɟڂ͝ͽ̵̵́̿ͮڂ́͝ڂͮʎǵͮڂɎɟΞɟˍ̵́ɟ̿͝ڂɂǵ˱ڂʎ́́˅ڂʡ˱ͮ́ڂɟΞɟ˱ͮ Ɏʡ̵͝ǵͮɂʎʡ˱ʄհڂǵ˱Ɏ ˍʡ˅ɟˍΰڂ˅˱́΢ڂʎ́΢ڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂ́ͮʎɟ̿ڂ˅ʡ˱Ɏ͝ڂ́ɿڂˍʡͮ͝ɟ˱ɟ̿͝ڂȻɟ͝ʡɎɟ͝ڂ͝ʡ˪̵ˍɟ ɂǵˍˍǵȻˍɟڂ́Ȼʽɟɂͮ͝ڂɟͮɂձ Վ Վ Վ


ԇձڂƗʎɟڂ^Ξɟ˱ͮڂ@ͽ͝ ԉԅ ǆʎʡˍɟڂǵڂ̵̵̿́ɟ̿ڂɟΞɟ˱ͮڂȻͽ͝ڂʡ͝ڂǵ˱ڂʡ˱ͮɟ̿ɟͮ͝ʡ˱ʄڂ̵ʡɟɂɟڂ́ɿڂʡ˱ɿ̿ǵͮ̿͝ͽɂͮͽ̿ǵˍ ́͝ɿͮ΢ǵ̿ɟڂʡ˱ڂʡͮ͝ɟˍɿհڂʡͮڂ΢́˱՟ͮڂȻɟڂͮʎɟڂɿ́ɂͽ͝ڂ́ɿڂͮʎʡ͝ڂȻ́́˅ձڂ^Ξɟ̿ΰڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄ ̵ǵɂ˅ǵʄɟڂ́̿ڂɿ̿ǵ˪ɟ΢́̿˅ڂ΢ʡˍˍڂǵˍ̿ɟǵɎΰڂ̵̿́ΞʡɎɟڂǵ˱ڂɟΞɟ˱ͮڂȻͽ͝ڂͮʎǵͮڂʎǵ͝ڂ˪́ͮ͝ڂ́ɿ ͮʎɟڂɿɟǵͮͽ̿ɟ͝ڂɎɟ͝ɂ̿ʡȻɟɎڂǵȻ́ΞɟձڂÄ˱ڂͮʎʡ͝ڂȻ́́˅հڂ΢ɟ՟̿ɟڂ˪́̿ɟڂʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ڂ΢ʎǵͮ ΢ɟڂɂǵ˱ڂɎ́ڂ΢ʡͮʎڂǵ˱ڂɟΞɟ˱ͮڂȻͽ͝ձ Ɖ́ڂͮ͝ǵ̿ͮʡ˱ʄڂɿ̿́˪ڂ˱́΢հڂ΢ɟ՟ˍˍڂǵ͝͝ͽ˪ɟڂͮʎǵͮڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂʡ͝ڂǵڂʄʡΞɟ˱ڂǵ˱Ɏڂ΢ɟ Ɏ́˱՟ͮڂ˱ɟɟɎڂͮ́ڂ΢́̿̿ΰڂǵȻ́ͽͮڂʡͮڂǵ˱ΰڂˍ́˱ʄɟ̿ձڂÄɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂɎ́ڂ́͝˪ɟڂɂ́Ɏɟ ɎʡΞʡ˱ʄڂͮ́ڂˍɟǵ̿˱ڂ˪́̿ɟհڂÄ՟Ɏڂ̿ɟɂ́˪˪ɟ˱Ɏڂͮ͝ǵ̿ͮʡ˱ʄڂ΢ʡͮʎڂͮʎɟڂ ̵ǵɂ˅ǵʄɟձڂÄͮ՟͝ڂǵڂ̵̵̿́ɟ̿ڂɟΞɟ˱ͮڂȻͽ͝ڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂɿ̿́˪ڂ΢ʎʡɂʎڂΰ́ͽڂɂǵ˱ڂˍɟǵ̿˱ ̻ͽʡͮɟڂǵڂˍ́ͮձ Ɖʡ˱ɂɟڂ΢ɟ՟ˍˍڂǵ͝͝ͽ˪ɟڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂʡ͝ڂǵˍ΢ǵΰ͝ڂǵڂ̵ǵ̿ͮڂ́ɿڂͮʎɟڂɿ̿ǵ˪ɟ΢́̿˅հڂ΢ɟ ΢́˱՟ͮڂɎʡ͝ɂͽ͝͝ڂͮɟͮ͝ʡ˱ʄڂʡͮ͝ڂʡ˱ͮɟ̿˱ǵˍڂ΢́̿˅ʡ˱ʄ͝ձ Ɨʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅հڂ΢ɟ՟ˍˍڂ͝ɟɟڂ˱ͽ˪ɟ̿́ͽ͝ڂɟΫǵ˪̵ˍɟ͝ڂ́ɿڂɟΞɟ˱ͮ͝ڂǵ˱Ɏ ˍʡͮ͝ɟ˱ɟ̿͝հڂǵ˱Ɏڂͮɟͮ͝ʡ˱ʄڂ΢ʎɟͮʎɟ̿ڂͮʎɟΰڂǵ̿ɟڂˍʡ˱˅ɟɎڂɂ́̿̿ɟɂͮˍΰڂʡ͝ڂǵ˱ڂʡ˪̵́̿ͮǵ˱ͮ ͮ͝ɟ̵ڂʡ˱ڂɎɟΞɟˍ̵́ʡ˱ʄڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ձ Ɨɟͮ͝ʡ˱ʄڂˍʡͮ͝ɟ˱ɟ̿͝ڂʡ˱ڂʡ́͝ˍǵͮʡ́˱ڂʡ͝ڂɎ́ǵȻˍɟڂȻΰڂ˪́ɂ˅ʡ˱ʄڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂʡͮ͝ɟˍɿڂǵ˱Ɏ ́Ȼ͝ɟ̿Ξʡ˱ʄڂ΢ʎǵͮڂˍʡͮ͝ɟ˱ɟ̿͝ڂ΢ɟ̿ɟڂͮ̿ʡʄʄɟ̿ɟɎհڂȻͽͮڂ΢ɟڂ͝ʎ́ͽˍɎڂɂ́˱͝ʡɎɟ̿ڂ΢ʎɟͮʎɟ̿ ͝ͽɂʎڂͮɟͮ͝͝ڂǵɎɎڂ˪ͽɂʎڂΞǵˍͽɟձڂĖǵͮɟ̿ڂʡ˱ڂͮʎʡ͝ڂȻ́́˅հڂ΢ɟ՟ˍˍڂɎʡ͝ɂ́Ξɟ̿ڂʎ́΢ڂ΢ɟ Ȼǵˍǵ˱ɂɟڂͽ˱ʡͮڂǵ˱Ɏڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝ʡ˱ʄհڂǵ˱Ɏڂͮʎɟڂˍǵͮͮɟ̿ڂ́˱ɟ͝ڂ΢ʡˍˍڂǵˍ̿ɟǵɎΰڂͮɟͮ͝ ́ͽ̿ڂˍʡͮ͝ɟ˱ɟ̿ڂɂ́˱ɿʡʄͽ̿ǵͮʡ́˱ձ ǆɟڂ͝ʎ́ͽˍɎ˱՟ͮڂ̿ɟ̵ɟǵͮڂͮɟͮ͝͝ڂɿ́̿ڂͮʎɟڂ͝ǵ˪ɟڂͮʎʡ˱ʄհڂ́͝ڂˍɟͮ՟͝ڂʎ́ˍɎڂ́ɿɿڂ́˱ڂ˪́ɂ˅ʡ˱ʄ ͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂɿ́̿ڂ˱́΢ڂǵ˱Ɏڂ͝ɟɟڂ΢ʎɟ̿ɟڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝͝ڂʄɟͮڂͽ͝ڂʡ˱ڂˍǵͮɟ̿ ɂʎǵ̵ͮɟ̿͝ձ


ԉձڂ^Ξɟ˱ͮ͝ ԉԆ Ä˱ڂɂ́˱ͮ̿ǵͮ͝ڂͮ́ڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝հڂɟΞɟ˱ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ڂ΢ʡˍˍڂʎǵΞɟڂ˪ͽɂʎڂ́ɿڂ́ͽ̿ ɿ́ɂͽ͝ڂͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅ձڂÄͮ՟͝ڂɂ̿ͽɂʡǵˍڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂ΢ʎǵͮڂǵ˱ڂɟΞɟ˱ͮڂʡ͝հڂ́͝ ΢ɟ՟ˍˍڂ̵͝ɟ˱Ɏڂͮʎʡ͝ڂ΢ʎ́ˍɟڂɂʎǵ̵ͮɟ̿ڂɎɟɎʡɂǵͮɟɎڂͮ́ڂʡͮձ Ä˱ڂɟ͝͝ɟ˱ɂɟհڂǵ˱ڂɟΞɟ˱ͮڂʡ͝ڂ˱́ͮʎʡ˱ʄڂ˪́̿ɟڂͮʎǵ˱ڂǵڂͮ͝ǵͮɟ˪ɟ˱ͮڂ́ɿڂգ́͝˪ɟͮʎʡ˱ʄ ʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂͮʎɟڂ͝ΰͮ͝ɟ˪դձڂÄͮ՟͝ڂǵڂ˪ɟ͝͝ǵʄɟڂͮʎǵͮ՟͝ڂȻ̿́ǵɎɂǵͮ͝ɟɎڂɿ́̿ڂǵ˱ΰ́˱ɟ ΢ʎ́՟͝ڂʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ڂʎɟǵ̿ʡ˱ʄڂʡͮձڂƗʎʡ͝ڂ˪ɟǵ˱͝ڂͮʎǵͮڂգǵ˱ڂɟΞɟ˱ͮդڂʡ͝˱՟ͮڂȻΰ Ɏɟɿʡ˱ʡͮʡ́˱ڂ́˱ˍΰڂȻ́ͽ˱Ɏڂͮ́ڂ́ͽ̿ڂ́΢˱ڂ̵̿́ʄ̿ǵ˪մڂɂ́˪̵ˍɟΫڂ͝ΰͮ͝ɟ˪͝ڂ˪ʡʄʎͮڂ˱ɟɟɎ ͮ́ڂȻ̿́ǵɎɂǵͮ͝ڂɟΞɟ˱ͮ͝ڂͮ́ڂͮʎɟڂ́ͽͮ͝ʡɎɟڂ΢́̿ˍɎհڂȻɟɂǵͽ͝ɟڂ́ͮʎɟ̿ڂ͝ΰͮ͝ɟ˪͝ڂˍʡͮ͝ɟ˱ڂͮ́ ͮʎɟ˪ձ @ͽͮڂ΢ɟ՟̿ɟڂʄɟͮͮʡ˱ʄڂǵʎɟǵɎڂ́ɿڂ́ͽ̿͝ɟˍΞɟ͝նڂɿʡ̿ͮ͝ڂ΢ɟڂ˱ɟɟɎڂͮ́ڂǵʄ̿ɟɟڂ́˱ڂͮʎɟڂɎɟͮǵʡˍ͝ ͮʎǵͮڂ˪ǵ˅ɟڂǵ˱ڂɟΞɟ˱ͮձڂÄ˱ڂ́͝˪ɟڂɂǵ͝ɟ͝հڂͮʎɟڂɟΞɟ˱ͮڂʡͮ͝ɟˍɿڂʡ͝ڂɟ˱́ͽʄʎڂɿ́̿ڂˍʡͮ͝ɟ˱ɟ̿͝ ͮ́ڂʎǵ˱ɎˍɟڂʡͮձڂÄ˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝մڂǵ˱ڂɟΞɟ˱ͮڂɂ́ͽˍɎڂȻɟڂǵ˱ڂգɟ˪̵ͮΰڂ˪ɟ͝͝ǵʄɟդձڂƗʎɟ ɿǵɂͮڂͮʎǵͮڂͮʎɟڂ˪ɟ͝͝ǵʄɟڂʡ͝ڂ͝ɟ˱ͮڂʡ͝ڂɟ˱́ͽʄʎձڂġǵ̿ͮʡ˱ڂ́΢ˍɟ̿ڂʄʡΞɟ͝ڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ ́ɿڂɟΞɟ˱ͮ͝ڂͮʎɟڂɿʡͮͮʡ˱ʄڂ˱ǵ˪ɟڂ́ɿڂ^Ξɟ˱ͮڂĩ́ͮʡɿʡɂǵͮʡ́˱մڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂǵ̿ɟڂ́˱ˍΰڂͽ͝ɟɎ ǵ͝ڂǵڂ̵ʡ˱ʄڂɿ́̿ڂͮʎɟʡ̿ڂˍʡͮ͝ɟ˱ɟ̿͝ձ Ɖͽɂʎڂǵ˱ڂɟΞɟ˱ͮڂ΢́ͽˍɎڂȻɟڂǵ͝ڂ͝ʡ˪̵ˍɟڂǵ͝ڂͮʎʡ͝մ Ǔ́ͽ՟ˍˍڂʡ˪˪ɟɎʡǵͮɟˍΰڂ˱́ͮʡɂɟڂͮʎǵͮڂʡͮ՟͝ڂɎʡɿɿʡɂͽˍͮڂͮ́ڂɂ́˪ɟڂͽ̵ڂ΢ʡͮʎڂǵڂʄ́́Ɏڂͽ͝ɟ ɂǵ͝ɟڂɿ́̿ڂ͝ͽɂʎڂɟΞɟ˱ͮ͝մڂǵڂ ڂɟΞɟ˱ͮڂ΢ʡͮʎ́ͽͮڂ˅˱́΢ʡ˱ʄڂ΢ʎʡɂʎ ɂǵ̿ͮڂ΢ǵ͝ڂɂʎɟɂ˅ɟɎڂ́ͽͮڂʡ͝ڂͽ͝ɟˍɟ͝͝ձڂ ́΢ɟΞɟ̿հڂΰ́ͽڂɂ́ͽˍɎڂɎɟ͝ʡʄ˱ڂ͝ΰͮ͝ɟ˪͝ڂͮʎǵͮ ΢́ͽˍɎڂˍʡͮ͝ɟ˱ڂͮ́ڂͮʎ́͝ɟڂ˱́ͮʡɿʡɂǵͮʡ́˱͝ڂǵ˱Ɏڂʡ˱ڂͮͽ̿˱ڂˍ́́˅ڂʡ˱ڂͮʎɟڂɎǵͮǵȻǵ͝ɟڂ́̿ ́͝˪ɟ΢ʎɟ̿ɟڂɟˍ͝ɟڂɿ́̿ڂ΢ʎǵͮڂɟΫǵɂͮˍΰڂɂʎǵ˱ʄɟɎձ


ԉձڂ^Ξɟ˱ͮ͝ ԉԇ ĩɟΞɟ̿ͮʎɟˍɟ͝͝հڂΰ́ͽڂ̵̿́ȻǵȻˍΰڂʎǵΞɟڂͮʎɟڂ͝ǵ˪ɟڂ̿ɟ͝ɟ̿Ξǵͮʡ́˱͝ڂǵ͝ڂÄڂɎ́մڂɟΞɟ˱ͮ͝ ΢ʡͮʎ́ͽͮڂǵ˱ΰڂɂ́˱ͮɟΫͮڂʡ˱ɿ́̿˪ǵͮʡ́˱ڂɎ́˱՟ͮڂ͝ɟɟ˪ڂͮʎǵͮڂͽ͝ɟɿͽˍձ Ɨʎǵͮ՟͝ڂ΢ʎΰڂ˪́ͮ͝ڂɟΞɟ˱ͮ͝ڂɂǵ̿̿ΰڂ́͝˪ɟڂ˅ʡ˱Ɏڂ́ɿڂͮ͝ǵͮɟڂ΢ʡͮʎڂͮʎɟ˪ձڂÄɿڂɟΞɟ˱ͮ͝ڂǵ̿ɟ ˪ɟ͝͝ǵʄɟ͝հڂͮʎɟ˱ڂͮʎɟʡ̿ڂɎǵͮǵڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂͮʎɟڂ˪ɟ͝͝ǵʄɟ՟͝ڂȻ́Ɏΰձڂġǵ̿ͮʡ˱ڂ́΢ˍɟ̿ ɂǵˍˍ͝ڂͮʎʡ͝ڂ̵̿ʡ˱ɂʡ̵ˍɟڂ^Ξɟ˱ͮՈHǵ̿̿ʡɟɎڂƉͮǵͮɟڂƗ̿ǵ˱͝ɿɟ̿մڂͮʎɟڂɟΞɟ˱ͮڂɂ́˱ͮǵʡ˱͝ڂ́͝˪ɟ ʡ˱ɿ́̿˪ǵͮʡ́˱ڂͮ́ڂ˪ǵ˅ɟڂʡͮڂ˪́̿ɟڂͽ͝ɟɿͽˍձڂÄ˱ڂͮʎɟڂɂǵ͝ɟڂ́ɿڂ́ͽ̿ڂ ɟΞɟ˱ͮհڂ΢ɟڂɂ́ͽˍɎڂǵɎɎڂǵڂɂǵ̿ͮڂÄSڂͮ́ڂʡ˱Ɏʡɂǵͮɟڂ΢ʎʡɂʎڂɂǵ̿ͮڂ΢ɟ՟̿ɟڂͮǵˍ˅ʡ˱ʄڂǵȻ́ͽͮմ ĩ́ͮɟڂͮʎǵͮڂÄڂ̵̿ɟɿɟ̿ڂͮ́ڂͽ͝ɟڂ̵ͽȻˍʡɂڂ̵̵̿́ɟ̿ͮʡɟ͝ڂʡ˱ڂɟΞɟ˱ͮ͝ձڂÄͮ՟͝ڂȻɟɟ˱ڂǵڂˍ́˱ʄ ͮ͝ǵ˱Ɏʡ˱ʄڂɂ́˱Ξɟ˱ͮʡ́˱ڂʡ˱ڂ́ͽ̿ڂ̵̿́ʽɟɂͮ͝ڂͮʎǵͮڂɟΞɟ˱ͮڂɎǵͮǵڂʡ͝ڂ̿ɟǵɎڂ́˱ˍΰհڂǵ˱Ɏ ΢ʡͮʎʡ˱ڂ́ͽ̿ڂͮɟǵ˪ڂ΢ɟ՟̿ɟڂɿʡ˱ɟڂ˅ɟɟ̵ʡ˱ʄڂͮʎǵͮڂ̿ͽˍɟڂ΢ʡͮʎ́ͽͮڂ̵̿́ʄ̿ǵ˪˪ǵͮʡɂǵˍˍΰ ɟ˱ɿ́̿ɂʡ˱ʄڂʡͮձڂÄɿڂΰ́ͽڂɎ́˱՟ͮڂɿɟɟˍڂɂ́˱ɿʡɎɟ˱ͮڂ΢ʡͮʎڂ͝ͽɂʎڂǵڂɎɟ͝ʡʄ˱ڂͮʎ́ͽʄʎհڂΰ́ͽ՟̿ɟ ɿ̿ɟɟڂͮ́ڂǵɎɎڂʄɟͮͮɟ̿͝ڂǵ˱Ɏڂ˪ǵ˅ɟڂΰ́ͽ̿ڂɟΞɟ˱ͮڂ̵̵̿́ɟ̿ͮʡɟ͝ڂ̵̿ʡΞǵͮɟڂʡ˱ͮ͝ɟǵɎձ ^Ξɟ˱ͮՈɂǵ̿̿ʡɟɎڂͮ͝ǵͮɟڂͮ̿ǵ˱͝ɿɟ̿ڂ̵́͝ɟ͝ڂͮʎɟڂ̻ͽɟͮ͝ʡ́˱ڂͮʎ́ͽʄʎմڂ΢ʎǵͮڂʡ˱ɿ́̿˪ǵͮʡ́˱ Ɏ́ڂ΢ɟڂ͝ɟ˱Ɏڂ΢ʡͮʎڂɟΞɟ˱ͮ͝հڂǵ˱Ɏڂ˪́̿ɟڂʡ˪̵́̿ͮǵ˱ͮˍΰհڂ΢ʎǵͮڂʡ˱ɿ́̿˪ǵͮʡ́˱ڂɎ́ڂ΢ɟ ˱́ͮԬڂH́ͽˍɎ˱՟ͮڂ΢ɟڂ͝ɟ˱Ɏڂͮʎɟڂɂǵ̿ͮڂ˪́Ɏɟˍڂǵ͝ڂǵڂ΢ʎ́ˍɟհڂʡ˱ͮ͝ɟǵɎڂ́ɿڂ́˱ˍΰڂʡͮ͝ڂÄSԬ Ėɟͮ՟͝ڂˍ́́˅ڂǵͮڂǵ˱ڂɟΫǵ˪̵ˍɟڂͮʎǵͮڂ΢́ͽˍɎڂ˪ǵ˅ɟڂͮʎɟڂ̵̿́Ȼˍɟ˪ڂ΢ʡͮʎڂ͝ͽɂʎڂǵ˱ ǵ̵̵̿́ǵɂʎڂɂˍɟǵ̿ɟ̿ձڂÄ˪ǵʄʡ˱ɟڂǵ˱ڂ ڂɟΞɟ˱ͮڂͮʎǵͮ՟͝ڂͮ̿ʡʄʄɟ̿ɟɎ ΢ʎɟ˱ڂͮʎɟڂʡ˱Ξ́ʡɂɟڂŴSڂʄɟ˱ɟ̿ǵͮ́̿ڂʎǵ͝ڂɿʡ˱ʡ͝ʎɟɎڂʡͮ͝ڂʽ́Ȼձڂǆ́ͽˍɎڂΰ́ͽڂ͝ɟ˱Ɏڂͮʎɟ ŴSڂɿʡˍɟڂʡͮ͝ɟˍɿڂΞʡǵڂͮʎɟڂɟΞɟ˱ͮհڂ́̿ڂ̿ǵͮʎɟ̿ڂʡͮ͝ڂ̵ǵͮʎԬڂÄɿڂ΢ɟ՟̿ɟڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮ͝ڂ́˱ˍΰ ǵ͝ڂǵ˱ڂʡ˱Ո˪ɟ˪́̿ΰڂ˪ɟɂʎǵ˱ʡ͝˪ڂͮ́ڂ͝ɟ˱Ɏڂ˪ɟ͝͝ǵʄɟ͝ڂʡ˱ڂ́ͽ̿ڂ́΢˱ڂɂ́ɎɟȻǵ͝ɟհ


ԉձڂ^Ξɟ˱ͮ͝ ԉԉ ͮʎɟ˱ڂͮʎɟڂǵ˱͝΢ɟ̿ڂ΢́ͽˍɎڂȻɟڂգ̵̿́ȻǵȻˍΰڂȻ́ͮʎդձڂ@ͽͮڂ΢ʎǵͮڂʡɿڂ΢ɟ՟Ɏڂ͝ɟ˱Ɏڂ́ͽ̿ ˪ɟ͝͝ǵʄɟ͝ڂǵɂ̿́͝͝ڂͮ́ڂ́ͮʎɟ̿ڂ͝ɟ̿Ξʡɂɟ͝հڂ́̿ڂ˪ǵΰȻɟڂͮ́̿͝ɟڂǵڂ͝ɟ̿ʡǵˍʡφɟɎڂΞɟ̿͝ʡ́˱ڂ́ɿ ɟΞɟ˱ͮ͝ڂʡ˱ڂǵڂɎǵͮǵȻǵ͝ɟԬڂƗʎɟ˱ڂ΢ɟڂ΢́ͽˍɎ˱՟ͮڂȻɟڂǵȻˍɟڂͮ́ڂ͝ɟ˱ɎڂͮʎɟڂŴSڂʡͮ͝ɟˍɿڂΞʡǵ ͮʎɟڂɟΞɟ˱ͮڂǵ͝ڂʡͮڂ΢́ͽˍɎڂˍɟǵɎڂͮ́ڂ͝ʡʄ˱ʡɿʡɂǵ˱ͮڂ˪ɟ˪́̿ΰڂʡ͝͝ͽɟ͝ձ Ɨʎɟ͝ɟڂ˅ʡ˱Ɏڂ́ɿڂ̵̿́Ȼˍɟ˪͝ڂ˪ʡʄʎͮڂ͝ɟɟ˪ڂˍʡ˅ɟڂǵ˱ڂɟɎʄɟڂɂǵ͝ɟڂȻͽͮڂͮʎɟ̿ɟ՟͝ڂ́˱ɟڂ΢ǵΰ ́ɿڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂÄڂɎʡɎ˱՟ͮڂ˪ɟ˱ͮʡ́˱ڂΰɟͮհڂǵ˱Ɏڂ΢ʎɟ̿ɟڂͮʎɟڂ̻ͽɟͮ͝ʡ́˱ڂ́ɿڂʎ́΢ ͮ́ڂ͝ɟ̿ʡǵˍʡφɟڂɟΞɟ˱ͮ͝ڂȻɟɂ́˪ɟ͝ڂΞɟ̿ΰڂʡ˪̵́̿ͮǵ˱ͮմڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձ ǆʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂ΢ɟڂ˪ɟǵ˱ڂͮʎǵͮڂͮʎɟڂ˪ɟ͝͝ǵʄɟ͝ڂʡ˱ڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂǵ̿ɟ˱՟ͮڂʽͽͮ͝ Ȼ̿́ǵɎɂǵͮ͝ɟɎڂǵ˱Ɏڂɿ́̿ʄ́ͮͮɟ˱ڂǵȻ́ͽͮձڂÄ˱ͮ͝ɟǵɎհڂɟΞɟ̿ΰڂɟΞɟ˱ͮڂʡ͝ڂͮ́̿͝ɟɎڂʡ˱ڂ́͝˪ɟ ˅ʡ˱Ɏڂ́ɿڂɎǵͮǵȻǵ͝ɟڂ́̿ڂ́͝˪ɟ΢ʎɟ̿ɟڂɟˍ͝ɟڂ́˱ڂɎʡ͝˅ձڂƗʎɟڂɿʡ̿ͮ͝ڂǵɎΞǵ˱ͮǵʄɟڂ́ɿڂɎ́ʡ˱ʄ ́͝ڂʡ͝ڂͮʎǵͮڂ΢ɟڂʄɟͮڂǵڂˍ́ʄڂ́ɿڂǵˍˍڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂͮʎɟڂ͝ΰͮ͝ɟ˪ձڂġ́̿ɟ ʡ˪̵́̿ͮǵ˱ͮˍΰڂͮʎ́ͽʄʎհڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɎ́ɟ͝˱՟ͮڂͽ͝ɟڂɟΞɟ˱ͮ͝ڂǵ͝ڂǵڂ˪ɟɂʎǵ˱ʡ͝˪ڂͮ́ ʎǵ˱Ɏˍɟڂ͝ɟɂ́˱Ɏǵ̿ΰڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂǵ͝ڂ΢ɟڂ́ɿͮɟ˱ڂ͝ɟɟڂʡ˱ڂĖǵ̿ǵΞɟˍնڂʡ˱ͮ͝ɟǵɎڂɟΞɟ˱ͮ͝ ͮʎɟ˪͝ɟˍΞɟ͝ڂȻɟɂ́˪ɟڂͮʎɟڂɂɟ˱ͮ̿ǵˍڂ˪ɟɂʎǵ˱ʡ͝˪ڂ́ɿڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ձ Ɨǵ˅ɟڂǵڂˍ́́˅ڂǵͮڂ́ͽ̿ڂ̵̿ɟΞʡ́ͽ͝ڂ ڂǵɂͮʡ́˱մ


3. Events 34 Here we dispatch the event only to handle side effects of the cart being checked out (updating inventory and sending an invoice PDF to the customer). What if we turned things around and “updating the cart’s status” is also considered part of those “side effects”? Our action would look like this: The handler dedicated to updating the cart would look like this:


ԉձڂ^Ξɟ˱ͮ͝ ԉԋ ĩ́΢հڂÄڂ̿ɟǵˍʡ͝ɟڂͮʎɟ̿ɟڂǵ̿ɟڂǵڂɿɟ΢ڂͮʎʡ˱ʄ͝ڂʎǵ̵̵ɟ˱ʡ˱ʄڂʎɟ̿ɟڂͮʎǵͮڂ˪ʡʄʎͮڂ͝ɟɟ˪ ͮ̿͝ǵ˱ʄɟձڂǆʎǵͮ՟͝ڂͮʎǵͮڂ ڂǵȻ́ͽͮԬڂǆʎΰڂʡ͝ڂͮʎɟڂɂʎɟɂ˅́ͽͮ Ɏǵͮɟڂ͝ͽɎɎɟ˱ˍΰڂ̵ǵ͝͝ɟɎڂʡ˱ͮ́ڂͮʎɟڂɟΞɟ˱ͮԬڂǆɟ՟ˍˍڂɂ́Ξɟ̿ڂͮʎ́͝ɟڂ̻ͽɟͮ͝ʡ́˱͝հڂǵ˱Ɏ ˪́̿ɟհڂ́́͝˱ձڂʡ̿ͮ͝ڂʡͮ՟͝ڂʡ˪̵́̿ͮǵ˱ͮڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂͮʎɟڂ͝ɟɂ́˱Ɏڂɂ̿ͽɂʡǵˍڂ̵ǵ̿ͮڂ́ɿ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձڂÄɿڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮ́̿͝ɟɎڂʡ˱ڂͮʎɟڂɎǵͮǵȻǵ͝ɟհڂǵ˱ɎڂʡɿڂɟΞɟ̿ΰͮʎʡ˱ʄڂʡ˱ ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʡ͝ڂǵڂ͝ʡɎɟڂɟɿɿɟɂͮڂ́ɿڂͮʎ́͝ɟڂɟΞɟ˱ͮ͝հڂ΢ʎǵͮڂ΢́ͽˍɎڂʎǵ̵̵ɟ˱ڂʡɿڂ΢ɟ ͮʎ̿ɟ΢ڂǵ΢ǵΰڂǵˍˍڂ́ͽ̿ڂɎǵͮǵڂɟΫɂɟ̵ͮڂɿ́̿ڂͮʎɟڂɟΞɟ˱ͮ͝հڂǵ˱Ɏڂ̿ɟ̵ˍǵΰɟɎڂǵˍˍڂɟΞɟ˱ͮ͝Ԭ Sʡ̵͝ǵͮɂʎڂͮʎɟ˪ڂǵʄǵʡ˱հڂͮ́ڂͮ̿ʡʄʄɟ̿ڂǵˍˍڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂ́˱ɂɟڂ˪́̿ɟձ Ä˪ǵʄʡ˱ɟڂʡɿڂͮʎɟ̿ɟڂǵˍ́͝ڂ΢ǵ͝ڂǵڂ ڂɟΞɟ˱ͮڂǵ˱Ɏڂǵڂ ɟΞɟ˱ͮհڂͮ́̿͝ɟɎڂʡ˱ڂͮʎɟڂɎǵͮǵȻǵ͝ɟڂ΢ʡͮʎڂǵˍˍڂ̿ɟˍɟΞǵ˱ͮڂɎǵͮǵձڂǆɟڂɂ́ͽˍɎڂͮʎ̿́΢ڂǵ΢ǵΰ ́ͽ̿ڂɂǵ̿ͮհڂǵ˱Ɏڂ̿ɟȻͽʡˍɎڂʡͮڂȻǵ͝ɟɎڂ́˱ڂͮʎɟڂʡ˱ɿ́̿˪ǵͮʡ́˱ڂ͝ǵΞɟɎڂʡ˱ڂͮʎɟڂͮ́̿͝ɟɎ ɟΞɟ˱ͮ͝ձڂƉͽɂʎڂǵڂɂ́ˍˍɟɂͮʡ́˱ڂ́ɿڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂɂǵˍˍɟɎڂǵ˱ڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪մڂʡͮ՟͝ ǵڂɂʎ̿́˱́ˍ́ʄʡɂǵˍڂˍʡͮ͝ڂ́ɿڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂȻɟˍ́˱ʄڂͮ́ʄɟͮʎɟ̿հڂɿ́̿ڂɟΫǵ˪̵ˍɟڂͮʎɟڂɟΞɟ˱ͮ͝ ͮʎǵͮڂ˪ǵ˅ɟڂͽ̵ڂ́˱ɟڂɂǵ̿ͮձ H́˪̵ǵ̿ɟڂͮʎʡ͝ڂǵ̵̵̿́ǵɂʎڂͮ́ڂͮ̿ǵɎʡͮʡ́˱ǵˍڂHżƣSڂǵ̵̵ˍʡɂǵͮʡ́˱͝ձڂƗʎɟڂ˪́ͮ͝ ʡ˪̵́̿ͮǵ˱ͮڂɎʡɿɿɟ̿ɟ˱ɂɟڂʡ͝ڂͮʎǵͮڂɟΞɟ̿ΰڂHżƣSڂǵɂͮʡ́˱ڂ΢ʡˍˍڂ́Ξɟ̿΢̿ʡͮɟڂɟΫʡͮ͝ʡ˱ʄ Ɏǵͮǵձڂ^Ξɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ́˱ˍΰڂǵɎɎ͝ڂ˱ɟ΢ڂɎǵͮǵհڂȻΰڂ̿ɟɂ́̿Ɏʡ˱ʄڂ˱ɟ΢ڂɟΞɟ˱ͮ͝ڂ́˱ڂ̵ͮ́ ́ɿڂͮʎɟڂ́ˍɎڂ́˱ɟ͝ձڂǓ́ͽڂ˱ɟΞɟ̿ڂˍ́͝ɟڂʡ˱ɿ́̿˪ǵͮʡ́˱ڂǵȻ́ͽͮڂ΢ʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂͮʎɟ ̵ǵͮ͝ձڂÄɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂǵɂʎʡɟΞɟڂͮʎɟڂ͝ǵ˪ɟڂ̿ɟ͝ͽˍͮڂʡ˱ڂHżƣSڂǵ̵̵ˍʡɂǵͮʡ́˱͝հڂΰ́ͽ՟Ɏ ʎǵΞɟڂͮ́ڂɟΫ̵ˍʡɂʡͮˍΰڂ̵̿́ΞʡɎɟڂˍ́ʄʄʡ˱ʄڂ́̿ڂʎʡͮ́̿͝ΰڂʡ˱ɿ̿ǵͮ̿͝ͽɂͮͽ̿ɟڂͮ́ڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿ ΢ʎǵͮڂʎǵ̵̵ɟ˱ɟɎհڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂͮʎʡ͝ڂʡ͝ڂǵڂʄʡΞɟ˱ڂɿ̿́˪ڂͮʎɟڂͮ͝ǵ̿ͮձ Äͮڂ˪ʡʄʎͮڂ͝ɟɟ˪ڂˍʡ˅ɟڂͮʎɟ̿ɟ՟͝ڂˍʡͮͮˍɟڂͮ́ڂʄǵʡ˱ڂɿ̿́˪ڂʎǵΞʡ˱ʄڂ͝ͽɂʎڂǵڂȻͽʡˍͮՈʡ˱ڂˍ́ʄհڂȻͽͮ ΢ɟ՟ˍˍڂɎʡ͝ɂ́Ξɟ̿ڂ͝ɟΞɟ̿ǵˍڂ̵́΢ɟ̿ɿͽˍڂ̵ǵͮͮɟ̿˱͝ڂͮʎǵͮڂȻͽʡˍɎڂ́˱ڂͮʎʡ͝ڂ͝ʡ˪̵ˍɟڂ̵̿ʡ˱ɂʡ̵ˍɟ ͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅ձڂÄ՟˪ڂ͝ͽ̿ɟڂΰ́ͽ՟ˍˍڂͮ͝ǵ̿ͮڂͮ́ڂǵ̵̵̿ɟɂʡǵͮɟڂͮʎɟڂ̵́΢ɟ̿ڂ́ɿ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂǵ͝ڂ΢ɟڂ̵̿́ʄ̿ɟ͝͝ձ


ԉձڂ^Ξɟ˱ͮ͝ ԉԍ Ɨʎɟ̿ɟڂǵ̿ɟڂ́͝˪ɟڂ͝ʡɎɟڂ˱́ͮɟ͝ڂͮ́ڂȻɟڂ˪ǵɎɟձڂǆʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂͮʎɟ̿ɟڂǵ̿ɟ ˍ́ͮ͝ڂ́ɿڂʡ˱ͮ̿ʡɂǵɂʡɟ͝ڂͮ́ڂɎɟǵˍڂ΢ʡͮʎմڂ͝ͽ̿ɟˍΰڂ΢ɟڂ΢́ͽˍɎ˱՟ͮڂ΢ǵ˱ͮڂͮ́ڂ͝ɟ˱Ɏڂǵ˱ڂʡ˱Ξ́ʡɂɟ ŴSڂǵڂ͝ɟɂ́˱Ɏڂͮʡ˪ɟڂͮ́ڂͮʎɟڂɂͽͮ́͝˪ɟ̿ڂ΢ʎɟ˱ڂ΢ɟڂ̿ɟȻͽʡˍɎڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱Ԭڂ ́΢ Ɏ́ڂ΢ɟڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂʡ˱ɂ̿ɟ˪ɟ˱ͮǵˍڂÄS͝ڂʡɿڂɟΞɟ̿ΰͮʎʡ˱ʄڂʡ͝ڂͮʎ̿́΢˱ڂǵ΢ǵΰԬڂ ́΢ ɂǵ˱ڂ΢ɟڂ˪ǵ˅ɟڂɟΞɟ˱ͮ͝ڂ͝ɟ̿ʡǵˍʡφǵȻˍɟڂ́͝ڂͮʎǵͮڂͮʎɟΰڂɂǵ˱ڂȻɟڂͮ́̿͝ɟɎڂʡ˱ڂǵ ɎǵͮǵȻǵ͝ɟԬ Ɨʎɟ̿ɟ՟͝ڂǵڂˍ́ͮڂ́ɿڂʄ̿́ͽ˱Ɏڂͮ́ڂɂ́Ξɟ̿ڂ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂǵ˱Ɏڂ΢ɟ՟ˍˍ ˱ɟɟɎڂͮʎɟڂȻɟͮͮɟ̿ڂ̵ǵ̿ͮڂ́ɿڂͮʎʡ͝ڂȻ́́˅ڂͮ́ڂ˪ǵ˱ǵʄɟڂʡͮڂǵˍˍհڂȻͽͮڂʡͮ՟͝ڂǵˍ̿ɟǵɎΰ ʡ˪̵́̿ͮǵ˱ͮڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱ɎڂͮʎɟڂȻɟ˱ɟɿʡͮ͝ڂʡͮڂȻ̿ʡ˱ʄ͝մ ͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂǵڂˍ́ʄڂ́ɿڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂΰ́ͽ̿ڂ͝ΰͮ͝ɟ˪ն ɟΞɟ˱ͮ͝ڂɂǵ˱ڂȻɟڂ̿ɟ̵ˍǵΰɟɎհڂ˪ɟǵ˱ʡ˱ʄڂΰ́ͽڂɂǵ˱ڂ̿ɟȻͽʡˍɎڂ́ˍɎڂͮ͝ǵͮɟհڂ́̿ڂȻͽʡˍɎ ˱ɟ΢ڂͮ͝ǵͮɟڂȻǵ͝ɟɎڂ́˱ڂ́ˍɎڂɟΞɟ˱ͮ͝ڂǵɿͮɟ̿ڂͮʎɟڂɿǵɂͮնڂǵ˱Ɏ ˪́Ɏɟˍˍʡ˱ʄڂ΢ʡͮʎڂɟΞɟ˱ͮ͝ڂʡ͝ڂǵڂ˱ǵͮͽ̿ǵˍڂ΢ǵΰڂ́ɿڂգͮʎʡ˱˅ʡ˱ʄڂǵȻ́ͽͮڂͮʎɟڂ΢́̿ˍɎդڂՌ ΢ɟ՟ˍˍڂɟΫ̵ˍ́̿ɟڂͮʎʡ͝ڂ̵ͮ́ʡɂڂʡ˱ڂͮʎɟڂ˱ɟΫͮڂɂʎǵ̵ͮɟ̿ձ Վ Վ Վ ͝ڂˍ́˱ʄڂǵ͝ڂ΢ɟڂ̿ɟ̵͝ɟɂͮڂͮʎɟڂͮ̿͝ʡɂͮڂȻ́ͽ˱Ɏǵ̿ʡɟ͝ڂͮʎǵͮڂ˪ǵ˅ɟڂǵ˱ڂɟΞɟ˱ͮڂՌڂǵ ͝ʡ˪̵ˍɟڂɎǵͮǵڂɂˍǵ͝͝ڂ΢ʡͮʎ́ͽͮڂǵ˱ΰڂˍ́ʄʡɂڂՌڂͮʎɟ̿ɟ՟͝ڂ˱́ڂ̿ɟǵ́͝˱ڂͮ́ڂ΢̿ʡͮɟڂɟΫ̵ˍʡɂʡͮ ͮɟͮ͝͝ڂɿ́̿ڂͮʎɟ˪ձڂƗʎǵͮڂʡ͝մڂ́˱ˍΰڂ΢ʎɟ˱ڂΰ́ͽڂͽ͝ɟڂͮ̿͝ʡɂͮˍΰڂͮΰ̵ɟɎڂ̵̵̿́ɟ̿ͮʡɟ͝ձ Ä՟˪ڂǵڂȻʡʄڂ̵̵̿́́˱ɟ˱ͮڂ́ɿڂͽ͝ʡ˱ʄڂŴ Ŵ՟͝ڂͮΰ̵ɟڂ͝ΰͮ͝ɟ˪ڂͮ́ڂʡͮ͝ڂɿͽˍˍڂɟΫͮɟ˱ͮڂǵ˱Ɏհڂǵ͝ ΢ɟˍˍڂǵ͝ڂͮʎǵͮհڂͽ͝ɟڂ΢ʎǵͮɟΞɟ̿՟͝ڂǵΞǵʡˍǵȻˍɟڂʡ˱ڂͮʎɟڂͮ͝ǵͮʡɂڂǵ˱ǵˍΰ͝ʡ͝ڂ΢́̿ˍɎڂͮ́ڂ̿ɟɎͽɂɟ ͮʎɟڂǵ˪́ͽ˱ͮڂ́ɿڂͮɟͮ͝͝ڂ˱ɟɟɎɟɎձڂSʡΞʡ˱ʄڂɎɟɟ̵ˍΰڂʡ˱ͮ́ڂͮʎɟڂ̵ͮ́ʡɂڂ́ɿڂͮ͝ǵͮʡɂڂǵ˱ǵˍΰ͝ʡ͝ ʡ͝ڂ́ͽͮ͝ʡɎɟڂͮʎɟڂ͝ɂ̵́ɟڂ́ɿڂͮʎʡ͝ڂȻ́́˅հڂȻͽͮڂʡɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂ̿ɟǵɎڂ˪́̿ɟڂǵȻ́ͽͮڂʡͮ ΰ́ͽڂɂǵ˱ڂ̿ɟǵɎڂ˪ΰڂȻ́́˅ڂգ̿́˱ͮڂĖʡ˱ɟڂŴ Ŵդձ


Ԋձڂġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ ԉԎ Ä˱ڂͮ̿ǵɎʡͮʡ́˱ǵˍڂHżƣSڂǵ̵̵ˍʡɂǵͮʡ́˱͝հڂ΢ɟڂͽ͝ͽǵˍˍΰڂͮʎʡ˱˅ڂʡ˱ڂͮɟ̿˪͝ڂ́ɿڂգɟ˱ͮʡͮʡɟ͝դڂ́̿ գ˪́Ɏɟˍ͝դձڂ́̿ڂɟΫǵ˪̵ˍɟհڂ΢ʎɟ˱ڂ́ͽ̿ڂɂˍʡɟ˱ͮڂͮɟˍˍ͝ڂͽ͝ڂͮʎɟΰڂ΢ǵ˱ͮڂͽ͝ڂͮ́ڂȻͽʡˍɎڂǵ ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮհڂ˪́ͮ͝ڂ́ɿڂͽ͝ڂʡ˱ͮ͝ʡ˱ɂͮʡΞɟˍΰڂͮʎʡ˱˅ڂǵȻ́ͽͮڂ΢ʎǵͮڂ˪́Ɏɟˍ͝ڂ΢́ͽˍɎڂȻɟ ̿ɟˍǵͮɟɎڂͮ́ڂͮʎǵͮڂɿɟǵͮͽ̿ɟձڂƗʎɟ̿ɟ՟͝ڂͮʎɟڂ հڂͮʎɟ̿ɟڂ̵̿́ȻǵȻˍΰڂ΢ʡˍˍڂȻɟڂǵ հڂǵڂ ڂǵ˱Ɏڂ ձڂǆɟڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂͮʎɟڂɎǵͮǵڂ͝ɂʎɟ˪ǵڂǵ˱Ɏ ΢́̿˅ڂ́ͽ̿ڂ΢ǵΰڂɿ̿́˪ڂͮʎɟ̿ɟڂͮ́΢ǵ̿Ɏ͝ڂͮʎɟڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰձ ǆʎɟ˱ڂΰ́ͽڂͮʎʡ˱˅ڂǵȻ́ͽͮڂʡͮհڂͮʎʡ͝ڂʡ͝ڂǵɂͮͽǵˍˍΰڂǵڂͮ̿͝ǵ˱ʄɟڂ΢ǵΰڂ́ɿڂ˪́Ɏɟˍˍʡ˱ʄڂ΢ʎǵͮ ʎǵ̵̵ɟ˱͝ڂʡ˱ڂͮʎɟڂ̿ɟǵˍڂ΢́̿ˍɎڂǵ͝ڂɂ́Ɏɟձڂ ͽ˪ǵ˱͝ڂɎ́˱՟ͮڂ́˱ˍΰڂͮʎʡ˱˅ڂʡ˱ڂͮɟ̿˪͝ڂ́ɿ ˱́ͽ˱͝ڂˍʡ˅ɟڂ ڂǵ˱Ɏڂ ձڂǃɟ̿Ȼ͝ڂǵ̿ɟڂɟ̻ͽǵˍˍΰڂʡ˪̵́̿ͮǵ˱ͮڂǵ͝ڂ΢ɟˍˍձڂÄɿڂΰ́ͽ՟Ɏ ǵ͝˅ڂ́͝˪ɟ́˱ɟڂͮ́ڂɎɟ͝ɂ̿ʡȻɟڂͮʎɟʡ̿ڂ̿ɟǵˍՈˍʡɿɟڂ͝ʎ̵̵́ʡ˱ʄڂ̵̿́ɂɟ͝͝հڂʡͮڂ΢́ͽˍɎڂ́͝ͽ˱Ɏ ˪́̿ɟڂˍʡ˅ɟڂͮʎʡ͝մ գÄڂʄ́ڂͮ́ڂͮʎɟڂ͝ʎ̵́հڂÄڂͮǵ˅ɟڂǵڂɂǵ̿ͮհڂÄڂ΢ǵˍ˅ڂǵ̿́ͽ˱Ɏڂͮʎɟڂǵʡ͝ˍɟ͝հڂÄڂɿʡˍˍڂ˪ΰڂɂǵ̿ͮհڂÄ ˪ǵ˅ɟڂ˪ΰڂ΢ǵΰڂͮ́΢ǵ̿Ɏ͝ڂͮʎɟڂɂǵ͝ʎڂ̿ɟʄʡͮ͝ɟ̿հڂǵ˱ɎڂÄڂ̵ǵΰڂͮʎɟڂɂǵ͝ʎʡɟ̿ձդ ǆɟڂͮʎʡ˱˅ڂʡ˱ڂ̵̿́ɂɟ͝͝ɟ͝հڂ΢ʡͮʎڂ˱́ͽ˱͝ڂǵ˱ɎڂΞɟ̿Ȼ͝հڂ˱́ͮڂɟ˱ͮʡͮʡɟ͝ڂ́˱ڂͮʎɟʡ̿ڂ́΢˱ձڂÄͮ ͮͽ̿˱͝ڂ́ͽͮڂʡͮڂȻɟɂ́˪ɟ͝ڂ˱ǵͮͽ̿ǵˍڂͮ́ڂɎɟ͝ʡʄ˱ڂ́ͽ̿ڂɂ́Ɏɟڂʡ˱ڂ΢ǵΰ͝ڂ́͝ڂͮʎǵͮڂʡͮڂ˪́̿ɟ ɂˍ́͝ɟˍΰڂ̿ɟ͝ɟ˪Ȼˍɟ͝ڂͮʎʡ͝ڂ΢ǵΰڂ́ɿڂͮʎʡ˱˅ʡ˱ʄձڂ˱ɎڂՌڂ΢ʎ́ڂɂ́ͽˍɎڂʎǵΞɟڂʄͽɟ͝͝ɟɎڂʡͮ ՌڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂǵڂ˪ͽɂʎڂȻɟͮͮɟ̿ڂͮ͝ǵ̿ͮʡ˱ʄڂ̵́ʡ˱ͮڂͮʎǵ˱ڂ˪́Ɏɟˍ͝ڂ́̿ڂɟ˱ͮʡͮʡɟ͝ڂͮ́ڂɎ́ ͮʎʡ͝ձ Ɨʎɟ̿ɟ՟͝ڂ հڂ ڂǵ˱Ɏڂ նڂͮʎɟ͝ɟڂɟΞɟ˱ͮ͝ ͮɟˍˍڂ́͝ڂ˪ͽɂʎڂ˪́̿ɟڂǵȻ́ͽͮڂ΢ʎǵͮڂͮʎɟڂ͝ΰͮ͝ɟ˪ڂɂǵ˱ڂǵɂͮͽǵˍˍΰڂɎ́հڂɂ́˪̵ǵ̿ɟɎڂͮ́ ʽͽͮ͝ڂ˪́Ɏɟˍ͝ձ


Ԋձڂġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ ԉԏ H́˪Ȼʡ˱ɟڂͮʎʡ͝ڂʡɎɟǵڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂ΢ʎɟ̿ɟڂͮʎɟڂɟΞɟ˱ͮڂʡͮ͝ɟˍɿڂʡ͝ڂ͝ǵΞɟɎհ ǵ˱ɎڂɟΞɟ̿ΰͮʎʡ˱ʄڂɟˍ͝ɟڂʡ͝ڂɂ́˱͝ʡɎɟ̿ɟɎڂǵڂ͝ʡɎɟՈɟɿɿɟɂͮձڂƗʎǵͮڂ˪ɟǵ˱͝ڂͮʎǵͮڂ˪́Ɏɟˍ͝ ˍʡ˅ɟڂ ڂǵ˱Ɏڂ ڂǵ̿ɟڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂՌڂ̿ɟ͝ͽˍͮ͝ڂՌڂ́ɿڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎǵͮ ʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂͮʎɟڂ͝ΰͮ͝ɟ˪ձڂƗʎɟΰڂǵ̿ɟڂ́˱ɟڂʡ˱ͮɟ̵̿̿ɟͮǵͮʡ́˱ڂ́ɿڂͮʎɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ձ ǆʎǵͮڂ΢ɟ՟Ɏڂɂǵˍˍڂգ˪́Ɏɟˍ͝դڂʡ˱ڂǵڂͮ̿ǵɎʡͮʡ́˱ǵˍڂĖǵ̿ǵΞɟˍڂǵ̵̵ˍʡɂǵͮʡ́˱ڂǵ̿ɟڂ˱́ڂˍ́˱ʄɟ̿ ͮʎɟڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎڂՈڂɟΞɟ˱ͮ͝ڂǵ̿ɟձڂġ́Ɏɟˍ͝ڂ˪ɟ̿ɟˍΰڂʄʡΞɟڂΰ́ͽڂǵڂ΢ʡ˱Ɏ́΢ڂͮ́ڂˍ́́˅ ʡ˱ͮ́ڂͮʎɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ձڂƗʎǵͮ՟͝ڂ΢ʎΰڂɿ̿́˪ڂʎɟ̿ɟڂ́˱ڂ́ͽͮհڂ΢ɟ՟ˍˍڂ˱́ͮڂͽ͝ɟڂͮʎɟڂͮɟ̿˪ գ˪́Ɏɟˍդڂǵ˱ΰ˪́̿ɟڂȻͽͮڂɂǵˍˍڂͮʎɟ˪ڂ̵̿́ʽɟɂͮʡ́˱͝ڂʡ˱ͮ͝ɟǵɎձ ǆɟ՟ˍˍڂˍ́́˅ڂǵͮڂ̵̿́ʽɟɂͮʡ́˱͝ڂʡ˱ڂɎɟ̵ͮʎڂʡ˱ڂͮʎɟڂ˱ɟΫͮڂɂʎǵ̵ͮɟ̿ڂȻɟɂǵͽ͝ɟڂɿʡ̿ͮ͝հڂÄڂ΢ǵ˱ͮ ͮ́ڂ͝ʎʡɿͮڂ́ͽ̿ڂɿ́ɂͽ͝ڂȻǵɂ˅ڂͮ́ڂͮʎɟڂɟΞɟ˱ͮ͝ձڂŴ̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟڂ́˱ˍΰڂǵڂ͝ʡɎɟڂɟɿɿɟɂͮڂ́ɿ ͮʎ́͝ɟڂɟΞɟ˱ͮ͝հڂǵ˱ɎڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂǵڂ˪́̿ɟڂǵɂɂͽ̿ǵͮɟڂ΢ǵΰڂ́ɿڂ̿ɟ̵̿ɟ͝ɟ˱ͮʡ˱ʄڂͮʎɟ ΢́̿ˍɎڂԲ́̿ڂǵڂ͝˪ǵˍˍڂ̵ǵ̿ͮڂ́ɿڂʡͮԳձڂƗʎǵͮڂ˪ɟǵ˱͝ڂͮʎǵͮڂ́ͽ̿ڂͮ͝ǵ̿ͮʡ˱ʄڂ̵́ʡ˱ͮڂ͝ʎ́ͽˍɎڂȻɟ Ȼΰڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ΢́̿̿ΰڂǵȻ́ͽͮڂǵˍˍڂͮʎɟʡ̿ڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂˍǵͮɟ̿ձ ǆʎɟ˱ڂǵڂɂˍʡɟ˱ͮڂǵ͝˅͝ڂΰ́ͽڂͮ́ڂȻͽʡˍɎڂǵڂ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮհڂΰ́ͽ՟ˍˍڂ̵̿́ȻǵȻˍΰڂ˪ǵ˅ɟ ́͝˪ɟڂ˅ʡ˱Ɏڂ́ɿڂǵ˱ǵˍΰ͝ʡ͝ڂȻɟɿ́̿ɟڂǵɂͮͽǵˍˍΰڂ΢̿ʡͮʡ˱ʄڂɂ́ɎɟձڂƗʎɟ͝ɟڂɂ́ͽˍɎڂȻɟڂͽ͝ɟ̿ ͮ́̿͝ʡɟ͝հڂƣġĖڂɎʡǵʄ̿ǵ˪͝հڂ΢ʎʡͮɟȻ́ǵ̿Ɏڂ͝˅ɟͮɂʎɟ͝հڂɟͮɂձڂÄڂ΢ǵ˱ͮڂͮ́ڂ̵ͽͮڂǵˍˍڂ́ɿ ͮʎ́͝ɟڂǵ͝ʡɎɟڂɿ́̿ڂ˱́΢ڂǵ˱Ɏڂ́˱ˍΰڂɿ́ɂͽ͝ڂ́˱ڂͮʎɟڂ˪́ͮ͝ڂʡ˪̵́̿ͮǵ˱ͮڂȻͽʡˍɎʡ˱ʄڂȻˍ́ɂ˅մ ɟΞɟ˱ͮ͝ձڂǆɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɎɟ͝ʡʄ˱ڂͮʎɟڂɂǵ̿ͮڂ͝ΰͮ͝ɟ˪ڂͮ́ʄɟͮʎɟ̿հڂǵ˱Ɏڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄ ͮ́ڂ˪ǵ˅ɟڂǵڂɎʡǵʄ̿ǵ˪ڂ́ɿڂͮʎɟڂ̵̿́ɂɟ͝͝ڂɿˍ́΢ڂɿʡ̿ͮ͝ձ


Ԋձڂġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ ԉԐ գڂ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮդհڂͮʎǵͮ՟͝ڂ΢ʎǵͮڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂ˪ǵ˅ɟձڂÄ˪ǵʄʡ˱ɟڂ΢ɟڂʎǵΞɟڂǵ ΢ʎʡͮɟȻ́ǵ̿Ɏڂʡ˱ڂɿ̿́˱ͮڂ́ɿڂͽ͝ڂǵ˱ɎڂǵڂȻͽ˱ɂʎڂ́ɿڂͮ͝ʡɂ˅ΰڂ˱́ͮɟ͝ڂͮʎǵͮڂ΢ɟڂɂǵ˱ڂͽ͝ɟڂͮ́ Ξʡ͝ͽǵˍʡφɟڂͮʎɟڂ̵̿́ɂɟ͝͝ڂɿˍ́΢ձڂǆʎǵͮڂɟΞɟ˱ͮ͝ڂɂ́ͽˍɎڂʎǵ̵̵ɟ˱ڂ΢ʡͮʎڂ́ͽ̿ڂɂǵ̿ͮԬڂǆɟ ɂ́ͽˍɎڂǵɎɎڂʡͮɟ˪͝ڂͮ́ڂʡͮհڂ΢ʎʡɂʎڂ΢ɟڂɂ́ͽˍɎڂǵˍ́͝ڂ̿ɟ˪́Ξɟڂǵʄǵʡ˱հڂǵ˱Ɏڂ΢ɟڂɂ́ͽˍɎ ɂʎɟɂ˅ڂʡͮڂ́ͽͮձڂĖɟͮ՟͝ڂΞʡ͝ͽǵˍʡφɟڂͮʎ́͝ɟڂɟΞɟ˱ͮ͝ձ ľɿڂɂ́ͽ̿͝ɟհڂգɂʎɟɂ˅ʡ˱ʄڂ́ͽͮڂǵڂɂǵ̿ͮդڂ˪ɟǵ˱͝ڂ΢ɟ՟ˍˍڂǵˍ́͝ڂʎǵΞɟڂͮ́ڂ˪ǵ˅ɟڂǵ ̵ǵΰ˪ɟ˱ͮձڂĖɟͮ՟͝ڂǵɎɎڂǵڂ ڂɟΞɟ˱ͮڂǵ͝ڂ΢ɟˍˍձ


Ԋձڂġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ Ԋԅ Äͮ՟͝ڂ͝ǵɿɟڂͮ́ڂ͝ǵΰڂͮʎǵͮڂ̵ǵΰ˪ɟ˱ͮ͝ڂ˪ʡʄʎͮڂ˱́ͮڂǵˍ΢ǵΰ͝ڂ͝ͽɂɂɟɟɎհڂ́͝ڂ΢ɟ՟ˍˍڂ̵̿́ȻǵȻˍΰ ˱ɟɟɎڂͮ́ڂ˪ǵ˅ɟڂǵڂɎʡͮ͝ʡ˱ɂͮʡ́˱ڂȻɟͮ΢ɟɟ˱ڂǵڂ̵ǵΰ˪ɟ˱ͮڂȻɟʡ˱ʄڂ̵ǵʡɎհڂǵ˱Ɏڂǵڂ̵ǵΰ˪ɟ˱ͮ ɿǵʡˍʡ˱ʄձ ǆʎǵͮ՟͝ڂͮ͝ʡˍˍڂ˪ʡ͝͝ʡ˱ʄڂʡ͝ڂ́͝˪ɟڂ˅ʡ˱Ɏڂ́ɿڂɟ˱Ɏڂ̿ɟ͝ͽˍͮձڂǆʎɟ˱ڂǵڂɂǵ̿ͮڂʡ͝ڂɂʎɟɂ˅ɟɎ ́ͽͮհڂʡͮڂͽ͝ͽǵˍˍΰڂ̿ɟ͝ͽˍͮ͝ڂʡ˱ڂ́͝˪ɟڂ˅ʡ˱Ɏڂ́ɿڂ́̿Ɏɟ̿ձ


Ԋձڂġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ ԊԆ Äͮڂǵˍ́͝ڂ˪ǵ˅ɟ͝ڂ͝ɟ˱͝ɟڂͮʎǵͮڂǵ˱ڂ́̿Ɏɟ̿ڂɂǵ˱ڂȻɟڂɂ́˪̵ˍɟͮɟɎհڂ˪ɟǵ˱ʡ˱ʄڂͮʎɟڂɂˍʡɟ˱ͮ ̿ɟɂɟʡΞɟɎڂͮʎɟʡ̿ڂ̵̿́Ɏͽɂͮ͝ڂǵ˱Ɏڂ˱́ͮʎʡ˱ʄڂ˪́̿ɟڂ͝ʎ́ͽˍɎڂȻɟڂɎ́˱ɟձڂÄɿڂǵ˱ڂ́̿Ɏɟ̿ڂɂǵ˱ Ȼɟڂɂ́˪̵ˍɟͮɟɎհڂʡͮڂ˪ǵ˅ɟ͝ڂ͝ɟ˱͝ɟڂͮʎǵͮڂʡͮڂɂǵ˱ڂǵˍ́͝ڂȻɟڂɂǵ˱ɂɟˍˍɟɎձڂ́̿ڂɟΫǵ˪̵ˍɟմ ʡɿڂͮʎɟڂ̵ǵΰ˪ɟ˱ͮڂɿǵʡˍɟɎհڂͮʎɟڂ́̿Ɏɟ̿ڂ͝ʎ́ͽˍɎ˱՟ͮڂɂ́˱ͮʡ˱ͽɟڂͮ́ڂȻɟڂ̵̿́ɂɟ͝͝ɟɎձ


Ԋձڂġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ Ԋԇ ʡ˱ǵˍˍΰհڂǵ˱Ɏڂͮʎʡ͝ڂʡ͝ڂǵڂ˪́̿ɟڂͮɟɂʎ˱ʡɂǵˍڂ́˱ɟմڂͮʎɟ̿ɟڂ˱ɟɟɎ͝ڂͮ́ڂȻɟڂ́͝˪ɟڂ˅ʡ˱Ɏڂ́ɿ գͮ͝ǵ̿ͮʡ˱ʄڂ̵́ʡ˱ͮդհڂȻɟɿ́̿ɟڂȻɟʡ˱ʄڂǵȻˍɟڂͮ́ڂǵɎɎڂʡͮɟ˪͝ڂͮ́ڂǵڂɂǵ̿ͮձڂڂɂͽͮ́͝˪ɟ̿ڂ΢ʡˍˍ ǵɂͮͽǵˍˍΰڂ˱ɟɟɎڂǵ˱ڂɟΫʡͮ͝ʡ˱ʄڂɂǵ̿ͮڂȻɟɿ́̿ɟڂǵɎɎʡ˱ʄڂʡͮɟ˪͝ڂͮ́ڂʡͮձڂÄ˱ڂ̿ɟǵˍڂˍʡɿɟհڂ΢ɟ՟Ɏ ɂǵˍˍڂͮʎʡ͝ڂǵɂͮʡ́˱ڂգͮǵ˅ʡ˱ʄڂǵڂɂǵ̿ͮդհڂȻͽͮڂͮʎǵͮڂɎ́ɟ͝˱՟ͮڂ̿ɟǵˍˍΰڂͮ̿ǵ˱͝ˍǵͮɟڂ΢ɟˍˍڂͮ́ڂǵ˱ ́˱ˍʡ˱ɟڂ͝ʎ̵́ձڂƉ́ڂˍɟͮ՟͝ڂɂǵˍˍڂͮʎʡ͝ڂɟΞɟ˱ͮڂ նڂʡͮڂ΢ʡˍˍڂ̵̿́ȻǵȻˍΰ ʎǵ̵̵ɟ˱ڂȻɟʎʡ˱Ɏڂͮʎɟڂ͝ɂɟ˱ɟ͝ڂ΢ʎɟ˱ڂǵڂͽ͝ɟ̿՟͝ڂ͝ɟ͝͝ʡ́˱ڂͮ͝ǵ̿ͮ͝հڂȻͽͮڂʡͮ՟ˍˍڂȻɟڂͮʎɟ̿ɟ ˱ɟΞɟ̿ͮʎɟˍɟ͝͝ձ


Ԋձڂġ́Ɏɟˍˍʡ˱ʄڂͮʎɟڂǆ́̿ˍɎ Ԋԉ ǆʎǵͮڂ΢ɟ՟Ξɟڂʽͽͮ͝ڂɎ́˱ɟڂ΢ʡͮʎڂ́ͽ̿ڂͮ͝ʡɂ˅ΰڂ˱́ͮɟ͝ڂʡ͝ڂɂǵˍˍɟɎڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂՌڂ́̿ ˍɟǵͮ͝հڂͮʎɟڂɿʡ̿ͮ͝ڂͮ͝ɟ̵ڂ́ɿڂʡͮձڂÄͮ՟͝ڂǵڂȻ̿ǵʡ˱ͮ́̿͝˪ʡ˱ʄڂͮɟɂʎ˱ʡ̻ͽɟڂͮʎǵͮڂǵʡ˪͝ڂͮ́ڂɂˍǵ̿ʡɿΰ ͮʎɟڂ̵̿́ɂɟ͝͝ڂɿˍ́΢ڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮ͝ձڂľͽ̿ڂɎʡǵʄ̿ǵ˪ڂʡ͝ڂͮ͝ʡˍˍڂ˪ʡ͝͝ʡ˱ʄڂͮʎʡ˱ʄ͝հڂȻͽͮ ͮ͝ǵ̿ͮʡ˱ʄڂ́ͽͮڂ΢ʡͮʎڂɟΞɟ˱ͮ͝ڂʡ͝ڂͮʎɟڂ΢ǵΰڂͮ́ڂʄ́մڂͮʎɟΰڂǵ̿ɟڂͮʎɟڂɂ́̿ɟڂȻͽʡˍɎʡ˱ʄ Ȼˍ́ɂ˅͝ڂ́ɿڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱հڂ́͝ڂʡͮڂ˪ǵ˅ɟ͝ڂ͝ɟ˱͝ɟڂͮ́ڂȻɟʄʡ˱ڂ΢ʡͮʎڂͮʎɟ˪ձ ^Ξɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂʎǵ͝ڂǵڂɿɟ΢ڂǵɎΞǵ˱ͮǵʄɟ͝ձڂĩ́̿˪ǵˍˍΰڂΰ́ͽ՟ɎڂɎ́ڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄ ͝ɟ͝͝ʡ́˱͝ڂ΢ʡͮʎڂΰ́ͽ̿ڂɂˍʡɟ˱ͮڂʡ˱ڂͮʎɟڂ͝ǵ˪ɟڂ̿́́˪ձڂÄͮ՟͝ڂǵ˱ڂɟǵ͝ΰڂ΢ǵΰڂɿ́̿ڂ˱́˱Ո ͮɟɂʎ˱ʡɂǵˍڂ̵ɟ̵́ˍɟڂͮ́ڂɎɟ͝ɂ̿ʡȻɟڂͮʎɟʡ̿ڂɟΫ̵ɟɂͮǵͮʡ́˱͝ڂ΢ʎʡˍɟڂ˪ǵ˅ʡ˱ʄڂǵڂɎʡǵʄ̿ǵ˪ ͮʎǵͮڂɂˍ́͝ɟˍΰڂ˪ǵͮɂʎɟ͝ڂͮʎɟڂǵɂͮͽǵˍڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂʡ˱ڂɂ́Ɏɟձڂͽ̿ͮʎɟ̿˪́̿ɟհڂʡͮ ɂǵ˱ڂȻɟڂɎ́˱ɟڂɂ́˪̵ˍɟͮɟˍΰڂ΢ʡͮʎ́ͽͮڂǵ˱ΰڂɂ́˪̵ͽͮɟ̿͝ڂ́̿ڂ́͝ɿͮ΢ǵ̿ɟնڂΰ́ͽڂʽͽͮ͝ ˱ɟɟɎڂǵڂȻͽ˱ɂʎڂ́ɿڂɂ́ˍ́̿ɟɎڂͮ͝ʡɂ˅ΰڂ˱́ͮɟ͝հڂǵڂ̵ɟ˱ڂǵ˱Ɏڂǵڂ΢ǵˍˍڂͮ́ڂͮ͝ʡɂ˅ڂͮʎɟ˪ڂͮ́ձ ľͽ̿ڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂ͝ɟ͝͝ʡ́˱հڂʎ́΢ɟΞɟ̿հڂʡ͝˱՟ͮڂɎ́˱ɟڂΰɟͮձڂƗʎɟ̿ɟ՟͝ڂˍ́ͮ͝ڂ́ɿ ʡ˱ɿ́̿˪ǵͮʡ́˱ڂ˪ʡ͝͝ʡ˱ʄڂͮ͝ʡˍˍձڂǆɟ՟ˍˍڂɂ́˱ͮʡ˱ͽɟڂͮ́ڂ΢́̿˅ڂ́˱ڂͮʎʡ͝ڂɎʡǵʄ̿ǵ˪ ͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅ձڂ@ͽͮڂɿʡ̿ͮ͝հڂ΢ɟ՟ˍˍڂʡ˪̵ˍɟ˪ɟ˱ͮڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ ǵ˱Ɏڂɿʡʄͽ̿ɟڂ́ͽͮڂǵڂ΢ǵΰڂͮ́ڂͮ́̿͝ɟڂͮʎɟ˪ձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԊԊ ǆʎɟ˱ڂ΢ɟڂɎʡ͝ɂͽ͝͝ɟɎڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂȻǵɂ˅ڂʡ˱ڂɂʎǵ̵ͮɟ̿ڂԉհڂÄڂɎɟ͝ɂ̿ʡȻɟɎڂʎ́΢ڂʡͮ ɂǵ˱ڂ͝ͽ̵̵́̿ͮڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂˍʡ˅ɟڂǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ڂɟΞɟ˱ͮ͝հڂ˪ʡɎɎˍɟ΢ǵ̿ɟհڂɟͮɂձ Ɖ́˪ɟͮʎʡ˱ʄڂͮʎǵͮڂÄڂɎʡɎ˱՟ͮڂ˪ɟ˱ͮʡ́˱ڂΰɟͮڂʡ͝ڂͮʎǵͮڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ڂʡ͝ڂǵˍ́͝ڂͮʎɟڂɟ˱ͮ̿ΰ ̵́ʡ˱ͮڂɿ́̿ڂͮ́̿͝ʡ˱ʄڂǵ˱Ɏڂ̿ɟ̵ˍǵΰʡ˱ʄڂɟΞɟ˱ͮ͝ڂʡ˱ڂǵ˱ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂǵ̵̵ˍʡɂǵͮʡ́˱ձڂÄ˱ ͮʎʡ͝ڂɂʎǵ̵ͮɟ̿հڂ΢ɟ՟ˍˍڂͮǵ˅ɟڂͮʎɟڂɿʡ̿ͮ͝ڂͮ͝ɟ̵͝ڂͮ́΢ǵ̿Ɏ͝ڂ΢́̿˅ʡ˱ʄڂ΢ʡͮʎڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ձ ̿́˪ڂʎɟ̿ɟڂ́˱ڂ́ͽͮհڂ́ͽ̿ڂɂ́Ɏɟڂ͝ǵ˪̵ˍɟ͝ڂ΢ʡˍˍڂȻɟڂ΢̿ʡͮͮɟ˱ڂʡ˱ڂǵڂĖǵ̿ǵΞɟˍ ǵ̵̵ˍʡɂǵͮʡ́˱հڂͽ͝ʡ˱ʄڂǵڂ̵ǵɂ˅ǵʄɟڂɎɟɎʡɂǵͮɟɎڂͮ́ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄմ ձڂƗʎʡ͝ڂ̵ǵɂ˅ǵʄɟڂʡ͝˱՟ͮڂ˱ɟɟɎɟɎڂɿ́̿ڂΰ́ͽڂͮ́ ɿ́ˍˍ́΢ڂǵˍ́˱ʄնڂʡͮڂ́˱ˍΰڂʄɟͮ͝ڂ̿ʡɎڂ́ɿڂȻ́̿ʡ˱ʄڂȻ́ʡˍɟ̵̿ˍǵͮɟڂɂ́Ɏɟڂͮʎǵͮڂ΢ɟ՟Ɏڂ́ͮʎɟ̿΢ʡ͝ɟ ˱ɟɟɎڂͮ́ڂ΢̿ʡͮɟڂ́ͽ̿͝ɟˍΞɟ͝հڂˍʡ˅ɟڂǵ˱ڂɟΞɟ˱ͮڂȻͽ͝ڂǵ͝ڂɎɟ͝ɂ̿ʡȻɟɎڂǵȻ́ΞɟձڂƗʎʡ͝ ̵ǵɂ˅ǵʄɟڂǵˍˍ́΢͝ڂͽ͝ڂͮ́ڂɿ́ɂͽ͝ڂ́˱ڂͮʎɟڂ̵ǵ̿ͮڂ΢ʎɟ̿ɟڂ΢ɟڂɂǵ˱ڂɎɟ͝ʡʄ˱ڂǵ˱ ǵ̵̵ˍʡɂǵͮʡ́˱ڂȻǵ͝ɟɎڂ́˱ڂɟΞɟ˱ͮ͝հڂʡ˱ͮ͝ɟǵɎڂ́ɿڂʎǵΞʡ˱ʄڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂǵˍˍڂ˅ʡ˱Ɏ͝ڂ́ɿ ʡ˱ɿ̿ǵͮ̿͝ͽɂͮͽ̿ɟڂɂ́Ɏɟձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ Ԋԋ ǆɟڂɟ˱ɎɟɎڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ڂɂʎǵ̵ͮɟ̿ڂ΢ʡͮʎڂǵڂɎʡǵʄ̿ǵ˪ڂͮʎǵͮڂˍ́́˅ɟɎڂˍʡ˅ɟڂͮʎʡ͝մ @ɟɿ́̿ɟڂ΢ɟڂͮ̿ǵ˱͝ˍǵͮɟڂͮʎʡ͝ڂɎʡǵʄ̿ǵ˪ڂͮ́ڂɂ́Ɏɟհڂʡͮ՟͝ڂȻɟͮ͝ڂͮ́ڂɎʡ͝ɂͽ͝͝ڂʎ́΢ڂ΢ɟ՟̿ɟ ʄ́ʡ˱ʄڂͮ́ڂʄ̿́ͽ̵ڂɂ́Ɏɟڂͮ́ʄɟͮʎɟ̿ձڂ^Ξɟ̿ΰͮʎʡ˱ʄڂʡ˱ڂ́ͽ̿ڂɎʡǵʄ̿ǵ˪ڂʡ͝ڂ̿ɟˍǵͮɟɎڂͮ́ ɂǵ̿ͮ͝հڂȻͽͮڂͮʎɟ̿ɟڂ΢ʡˍˍڂȻɟڂ˪ͽɂʎڂ˪́̿ɟڂɂ́ɎɟڂǵɎɎɟɎڂ́˱ڂ̵ͮ́ڂ́ɿڂͮʎ́͝ɟڂɟΞɟ˱ͮ͝ձڂÄͮ՟͝ ʄ́́Ɏڂͮ́ڂɂ́˪ɟڂͽ̵ڂ΢ʡͮʎڂ́͝˪ɟڂ́̿ͮ͝ڂ́ɿڂɂǵͮɟʄ́̿ʡφǵͮʡ́˱հڂͮ́ڂ˅ɟɟ̵ڂ́ͽ̿ڂʡ˱ɎʡΞʡɎͽǵˍ ̵ǵ̿ͮ͝ڂ˪ǵʡ˱ͮǵʡ˱ǵȻˍɟձڂÄڂˍʡ˅ɟڂͮ́ڂɎ̿ǵ΢ڂ́͝˪ɟڂʡ˱̵͝ʡ̿ǵͮʡ́˱ڂɿ̿́˪ڂͮʎɟڂSSS ɂ́˪˪ͽ˱ʡͮΰڂǵ˱Ɏڂ˪ǵ˅ɟڂ́͝ՈɂǵˍˍɟɎڂǵʄʄ̿ɟʄǵͮɟ͝մڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂʡ͝ڂǵڂʄ̿́ͽ̵ڂ́ɿ ɂ́Ɏɟڂͮʎǵͮڂɂǵ˱ڂȻɟڂɂ́˱͝ʡɎɟ̿ɟɎڂգǵڂ΢ʎ́ˍɟդձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ Ԋԍ ڂʄ̿ɟǵͮڂ́͝ͽ̿ɂɟڂ́˱ڂͮʎɟڂ̵ͮ́ʡɂڂ́ɿڂǵʄʄ̿ɟʄǵͮɟ͝ڂʡ͝ڂ^̿ʡɂڂ^Ξǵ˱͝՟ڂȻ́́˅ڂɂǵˍˍɟɎ գŚ˪ǵʡ˱ՈS̿ʡΞɟ˱ڂSɟ͝ʡʄ˱դհڂͮʎɟ̿ɟ՟͝ڂǵˍ́͝ڂġǵ̿ͮʡ˱ڂ́΢ˍɟ̿ڂ΢ʎ́ڂɎɟ͝ɂ̿ʡȻɟ͝ڂͮʎɟ˪ ˍʡ˅ɟڂ́͝մ Ä˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝մڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿ɟ̵̿ɟ͝ɟ˱ͮ͝ڂǵڂʄ̿́ͽ̵ڂ́ɿڂɂ́˱ɂɟ̵ͮ͝ڂͮʎǵͮڂȻɟˍ́˱ʄ ͮ́ʄɟͮʎɟ̿հڂˍʡ˅ɟڂ́̿Ɏɟ̿͝ڂǵ˱Ɏڂͮʎɟʡ̿ڂˍʡ˱ɟ͝ձڂÄͮڂɎ́ɟ͝˱՟ͮڂ˪ǵ˅ɟڂ͝ɟ˱͝ɟڂͮ́ڂ΢́̿˅ڂ΢ʡͮʎ ́̿Ɏɟ̿ڂˍʡ˱ɟ͝ڂ́ͽͮ͝ʡɎɟڂͮʎɟڂɂ́˱ͮɟΫͮڂ́ɿڂ́̿Ɏɟ̿͝հڂ΢ʎʡɂʎڂʡ͝ڂ΢ʎΰڂǵ˱ڂ́̿Ɏɟ̿ڂǵ˱Ɏڂʡͮ͝ ˍʡ˱ɟ͝ڂɂǵ˱ڂȻɟڂɂ́˱͝ʡɎɟ̿ɟɎڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂǵ͝ڂǵڂ΢ʎ́ˍɟձ ǆʡͮʎڂͮʎǵͮڂʡ˱ڂ˪ʡ˱Ɏհڂ΢ɟ՟̿ɟڂǵȻˍɟڂͮ́ڂʡɎɟ˱ͮʡɿΰڂɿ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟ͝ڂʡ˱ڂ́ͽ̿ڂɎʡǵʄ̿ǵ˪մ ͮʎɟڂɂǵ̿ͮհڂ̿ɟ̵́͝˱͝ʡȻˍɟڂɿ́̿ڂɂͽͮ́͝˪ɟ̿͝ڂǵɎɎʡ˱ʄڂǵ˱Ɏڂ̿ɟ˪́Ξʡ˱ʄڂʡͮɟ˪͝ڂͮ́ڂǵ˱Ɏ ɿ̿́˪ڂͮʎɟʡ̿ڂɂǵ̿ͮհڂͽ̵ڂͽ˱ͮʡˍڂͮʎɟڂ̵́ʡ˱ͮڂ́ɿڂɂʎɟɂ˅ʡ˱ʄڂʡͮڂ́ͽͮն ͮʎɟڂ́̿Ɏɟ̿հڂ̿ɟ̵́͝˱͝ʡȻˍɟڂɿ́̿ڂͮʎɟڂɿˍ́΢ڂͮʎǵͮڂʎǵ̵̵ɟ˱͝ڂǵɿͮɟ̿ڂͮʎɟڂɂǵ̿ͮڂʡ͝ ɂʎɟɂ˅ɟɎڂ́ͽͮն ǵڂ̵̿́Ɏͽɂͮ՟͝ڂʡ˱Ξɟ˱ͮ́̿ΰհڂ΢ʎʡɂʎڂʡ͝ڂǵڂ͝ɟɂ́˱Ɏǵ̿ΰڂɂ́˱ɂɟ̿˱ڂ΢ʎɟ˱ڂɂͽͮ́͝˪ɟ̿͝ ǵ̿ɟڂǵɎɎʡ˱ʄڂʡͮɟ˪͝ڂͮ́ڂͮʎɟʡ̿ڂɂǵ̿ͮնڂǵ˱Ɏ ͮʎɟڂ̵ǵΰ˪ɟ˱ͮհڂ΢ʎʡɂʎڂɎɟ͝ɟ̿Ξɟ͝ڂʡͮ͝ڂ́΢˱ڂ̵̿́ɂɟ͝͝ڂɿˍ́΢հڂʄʡΞɟ˱ڂǵˍˍڂͮʎɟڂͮ͝ǵͮɟ ɂʎǵ˱ʄɟ͝ڂͮʎǵͮڂͽ͝ͽǵˍˍΰڂɂ́˪ɟڂǵˍ́˱ʄڂ΢ʡͮʎڂʡͮձ ڂSSSڂǵʄʄ̿ɟʄǵͮɟڂʡ͝ڂǵڂɂˍͽͮ͝ɟ̿ڂ́ɿڂɎ́˪ǵʡ˱ڂ́Ȼʽɟɂͮ͝ڂͮʎǵͮڂɂǵ˱ڂȻɟڂͮ̿ɟǵͮɟɎڂǵ͝ڂǵ ͝ʡ˱ʄˍɟڂͽ˱ʡͮձڂ˱ڂɟΫǵ˪̵ˍɟڂ˪ǵΰڂȻɟڂǵ˱ڂ́̿Ɏɟ̿ڂǵ˱Ɏڂʡͮ͝ڂˍʡ˱ɟՈʡͮɟ˪͝նڂͮʎɟ͝ɟڂ΢ʡˍˍڂȻɟ ͝ɟ̵ǵ̿ǵͮɟڂ́Ȼʽɟɂͮ͝հڂȻͽͮڂʡͮ՟͝ڂͽ͝ɟɿͽˍڂͮ́ڂͮ̿ɟǵͮڂͮʎɟڂ́̿Ɏɟ̿ڂԲͮ́ʄɟͮʎɟ̿ڂ΢ʡͮʎڂʡͮ͝ڂˍʡ˱ɟ ʡͮɟ˪͝Գڂǵ͝ڂǵڂ͝ʡ˱ʄˍɟڂǵʄʄ̿ɟʄǵͮɟձ Վ Վ Վ Վ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԊԎ żɟɿˍɟɂͮʡ˱ʄڂͮʎɟ͝ɟڂɂʎǵ˱ʄɟ͝ڂ́˱ڂͮʎɟڂɎʡǵʄ̿ǵ˪հڂ΢ɟڂɟ˱Ɏڂͽ̵ڂ΢ʡͮʎڂ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟ ͮʎʡ͝մ ́̿ڂ˱́΢հڂ΢ɟ՟̿ɟڂ́˱ˍΰڂͽ͝ʡ˱ʄڂǵʄʄ̿ɟʄǵͮɟ͝ڂǵ͝ڂǵڂ΢ǵΰڂ́ɿڂʄ̿́ͽ̵ʡ˱ʄڂɂ́Ɏɟڂͮ́ʄɟͮʎɟ̿հ Ȼͽͮڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂͮǵ˅ɟڂʡͮڂǵڂɿɟ΢ڂͮ͝ɟ̵͝ڂɿͽ̿ͮʎɟ̿ڂʡ˱ڂͽ̵ɂ́˪ʡ˱ʄڂɂʎǵ̵ͮɟ̿͝ձڂǆɟ՟̿ɟ ʄ́ʡ˱ʄڂͮ́ڂǵ͝͝ʡʄ˱ڂǵ˱ڂʡɎɟ˱ͮʡͮΰڂͮ́ڂͮʎ́͝ɟڂǵʄʄ̿ɟʄǵͮɟ͝ڂ́͝ڂͮʎǵͮڂǵˍˍڂɟΞɟ˱ͮ͝ڂ΢ʡˍˍڂȻɟ ̿ɟˍǵͮɟɎڂͮ́ڂǵڂ̵͝ɟɂʡɿʡɂڂǵʄʄ̿ɟʄǵͮɟڂʡ˱ͮ͝ǵ˱ɂɟձڂƗʎʡ˱˅ڂ́ɿڂʡͮڂˍʡ˅ɟڂΰ́ͽ՟Ɏڂǵ͝͝ʡʄ˱ڂǵ˱ڂÄS ͮ́ڂǵڂ ڂ^ˍ̻́ͽɟ˱ͮڂ˪́ɎɟˍձڂÄ˱ͮ͝ɟǵɎڂ́ɿڂ͝ͽɂʎڂǵ˱ڂÄSڂʡɎɟ˱ͮʡɿΰʡ˱ʄڂ́˱ˍΰڂ́˱ɟ ɎǵͮǵȻǵ͝ɟڂ̿́΢հڂʡͮ՟ˍˍڂȻɟڂͽ͝ɟɎڂǵ͝ڂͮʎɟڂʡɎɟ˱ͮʡͮΰڂ́ɿڂͮʎɟڂʄ̿́ͽ̵հڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟհڂǵ͝ ǵڂ΢ʎ́ˍɟձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ Ԋԏ Ėʡ˅ɟ΢ʡ͝ɟհڂ΢ʎɟ˱ɟΞɟ̿ڂǵ˱ڂɟΞɟ˱ͮڂʡ͝ڂɎʡ̵͝ǵͮɂʎɟɎհڂʡͮ՟ˍˍڂ́̿ʡʄʡ˱ǵͮɟڂɿ̿́˪ڂ́˱ɟڂ́ɿ ͮʎɟ͝ɟڂǵʄʄ̿ɟʄǵͮɟ͝ձڂÄͮ՟ˍˍڂȻɟڂɂ̿ͽɂʡǵˍڂͮ́ڂȻɟڂǵȻˍɟڂͮ́ڂͮ̿ǵɂɟڂȻǵɂ˅ڂǵ˱ڂɟΞɟ˱ͮڂͮ́ڂʡͮ͝ ̵́ʡ˱ͮڂ́ɿڂ́̿ʡʄʡ˱ձڂ́̿ڂɟΫǵ˪̵ˍɟմڂգͮʎʡ͝ڂ ڂɟΞɟ˱ͮڂʡ͝ڂǵ́͝͝ɂʡǵͮɟɎڂ΢ʡͮʎ ɂǵ̿ͮڂ˱ͽ˪Ȼɟ̿ڂԆդձڂÄ˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝հڂͮʎʡ͝ڂɟΞɟ˱ͮڂ́̿ʡʄʡ˱ǵͮɟɎڂɿ̿́˪ڂͮʎɟڂ ǵʄʄ̿ɟʄǵͮɟհڂǵ˱Ɏڂ̵͝ɟɂʡɿʡɂǵˍˍΰڂͮʎɟڂ́˱ɟڂ΢ʡͮʎڂÄSڂ ձ Ɖ̵ɟǵ˅ʡ˱ʄڂ́ɿڂͮʎ́͝ɟڂÄS͝հڂͮʎɟ̿ɟ՟͝ڂǵ˱ڂʡ˪̵́̿ͮǵ˱ͮڂ˱́ͮɟڂͮ́ڂ˪ǵ˅ɟڂǵȻ́ͽͮڂͮʎɟ˪ձڂǆɟ ɟͮ͝ǵȻˍʡ͝ʎɟɎڂͮʎǵͮڂɟΞɟ˱ͮ͝ڂ΢ʡˍˍڂȻɟڂͮʎɟڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎڂʡ˱ڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱հ ΢ʎʡɂʎڂ˪ɟǵ˱͝ڂͮʎǵͮڂ΢ɟڂ͝ʎ́ͽˍɎڂ˱ɟΞɟ̿ڂ̿ɟˍΰڂ́˱ڂɎǵͮǵڂͮʎǵͮ՟͝ڂͽ˱˅˱́΢˱ڂͮ́ڂͮʎɟ ɟΞɟ˱ͮձڂÄS͝ڂǵ̿ɟڂͮʎɟڂ̵ɟ̿ɿɟɂͮڂɟΫǵ˪̵ˍɟմڂʡɿڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂʡ˱ʡͮʡǵˍʡφɟڂǵڂ հڂʡͮ ΢́ͽˍɎڂ˱́̿˪ǵˍˍΰڂȻɟڂǵ͝͝ʡʄ˱ɟɎڂǵ˱ڂÄSڂʄʡΞɟ˱ڂȻΰڂͮʎɟڂɎǵͮǵȻǵ͝ɟڂͽ͝ʡ˱ʄڂǵ˱ڂǵͽͮ́Ո ʡ˱ɂ̿ɟ˪ɟ˱ͮʡ˱ʄڂ˅ɟΰձڂ ́΢ɟΞɟ̿հڂʡɿڂ΢ɟڂͮʎ̿́΢ڂǵ΢ǵΰڂ́ͽ̿ڂ̵̿́ʽɟɂͮʡ́˱͝ڂͮ́ڂ̿ɟȻͽʡˍɎ ͮʎɟ˪ڂɿ̿́˪ڂͮʎɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪հڂ΢ɟ՟Ɏڂˍ́͝ɟڂͮʎɟڂ́̿ʡʄʡ˱ǵˍڂÄSڂǵ˱ɎڂͮʎɟڂɎǵͮǵȻǵ͝ɟ ΢́ͽˍɎڂʄɟ˱ɟ̿ǵͮɟڂǵڂ˱ɟ΢ڂ́˱ɟձڂÄ˪ǵʄʡ˱ɟڂͮʎɟ̿ɟڂ΢ɟ̿ɟڂ́ͮʎɟ̿ڂ̿ɟ́͝ͽ̿ɂɟ͝ڂˍʡ˱˅ʡ˱ʄڂͮ́ ͮʎǵͮڂɂǵ̿ͮڂ΢ʡͮʎڂʡͮ͝ڂÄSհڂ΢ʎʡɂʎڂ͝ͽɎɎɟ˱ˍΰڂɂʎǵ˱ʄɟɎڂȻɟɂǵͽ͝ɟڂ΢ɟڂɎɟɂʡɎɟɎڂͮ́ ̿ɟȻͽʡˍɎڂǵˍˍڂɂǵ̿ͮ͝ձڂƗʎʡ͝ڂ΢́ͽˍɎڂ̿ɟ͝ͽˍͮڂʡ˱ڂ˱ͽ˪ɟ̿́ͽ͝ڂǵ˪́ͽ˱ͮ͝ڂ́ɿڂ̵̿́Ȼˍɟ˪͝ڂǵ˱Ɏ Ȼͽʄ͝ձ Čɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂ́ͽ̿ڂ́˱ɟڂɂ̿ͽɂʡǵˍڂ̿ͽˍɟڂ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄմڂɟΞɟ˱ͮ͝ ǵ̿ɟڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎձڂÄɿڂɎǵͮǵڂʡ͝˱՟ͮڂ̵̿ɟ͝ɟ˱ͮڂ́˱ڂǵ˱ڂɟΞɟ˱ͮհڂʡͮڂɂǵ˱՟ͮڂȻɟ ͮ̿ͽͮ͝ɟɎձڂÄ˱ڂ̵̿ǵɂͮʡɂɟհڂͮʎʡ͝ڂ˪ɟǵ˱͝ڂͮʎǵͮڂ΢ɟ՟ˍˍڂͽ͝ɟڂƣƣÄS͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂÄS͝հ Ȼɟɂǵͽ͝ɟڂͮʎɟΰڂǵ̿ɟڂ˪ͽɂʎڂ͝ʡ˪̵ˍɟ̿ڂͮ́ڂʄɟ˱ɟ̿ǵͮɟڂɿ̿́˪ڂͮʎɟڂ́ͽͮ͝ʡɎɟڂՌڂΰ́ͽ՟ˍˍڂ͝ɟɟ ͮʎʡ͝ڂʡ˱ڂ̵̿ǵɂͮʡɂɟڂ́́͝˱ձ ĩɟΫͮհڂǵ͝ڂ΢ɟڂ͝ǵ΢ڂʡ˱ڂɂʎǵ̵ͮɟ̿ڂԊհڂ΢ɟڂ͝ʎ́ͽˍɎڂɂǵ̿ɟɿͽˍˍΰڂͮʎʡ˱˅ڂǵȻ́ͽͮڂ΢ʎǵͮڂɎǵͮǵ ΢ɟڂ͝ɟ˱Ɏڂ΢ʡͮʎڂɟΞɟ˱ͮ͝ձڂżɟ˪ɟ˪Ȼɟ̿հڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂ͝ǵΞɟڂͮʎɟ͝ɟڂ˪ɟ͝͝ǵʄɟ͝ڂʡ˱ڂǵ ɎǵͮǵȻǵ͝ɟհڂ́͝ڂʡͮ՟͝ڂɂ̿ͽɂʡǵˍڂͮʎɟΰڂɂǵ˱ڂȻɟڂ̵̵̿́ɟ̿ˍΰڂ͝ɟ̿ʡǵˍʡφɟɎձڂÄͮ՟͝ڂȻɟͮ͝ڂ˱́ͮڂͮ́ ͮ́̿͝ɟڂɂ́˪̵ˍɟΫڂ́Ȼʽɟɂͮ͝ڂǵ͝ڂǵڂ΢ʎ́ˍɟڂȻͽͮڂͮ́ڂɂ́˱Ξɟ̿ͮڂͮʎɟ˪ڂͮ́ڂǵ˱ڂɟǵ͝ʡˍΰ ͮ́̿͝ǵȻˍɟڂɿ́̿˪ǵͮձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԊԐ ǆʡͮʎڂǵˍˍڂ́ɿڂͮʎǵͮڂȻɟʡ˱ʄڂ͝ǵʡɎհڂˍɟͮ՟͝ڂˍ́́˅ڂǵͮڂ΢ʎǵͮڂ́ͽ̿ڂɿʡ̿ͮ͝ڂɟΞɟ˱ͮڂ΢́ͽˍɎڂˍ́́˅ڂˍʡ˅ɟհ ͮʎɟڂ ڂɟΞɟ˱ͮմ ĩ́ͮʡɂɟڂͮʎɟڂ ڂɂˍǵ͝͝ڂ΢ɟ՟̿ɟڂɟΫͮɟ˱Ɏʡ˱ʄڂɿ̿́˪հڂ̵̿́ΞʡɎɟɎڂȻΰڂͮʎɟ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̵ǵɂ˅ǵʄɟձڂÄͮڂǵɎɎ͝ڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂɿ́̿ڂ͝ɟ̿ʡǵˍʡφʡ˱ʄڂǵ˱Ɏ Ɏɟ͝ɟ̿ʡǵˍʡφʡ˱ʄڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ձڂƗʎɟڂ̿ɟͮ͝ڂʡ͝ڂɿǵʡ̿ˍΰڂ͝ʡ˪̵ˍɟմڂʡͮ՟͝ڂǵڂɂˍǵ͝͝ڂɂ́˱ͮǵʡ˱ʡ˱ʄ ́͝˪ɟڂɎǵͮǵڂ΢ʎʡɂʎڂʡ͝ڂ̿ɟˍɟΞǵ˱ͮڂͮ́ڂգ΢ʎɟ˱ڂǵڂɂǵ̿ͮڂʡ͝ڂʡ˱ʡͮʡǵˍʡφɟɎդձڂľ˱ɟڂ́ɿڂʡͮ͝ ̵̵̿́ɟ̿ͮʡɟ͝ڂʡ͝ڂͮʎɟڂɂǵ̿ͮ՟͝ڂƣƣÄSնڂǵ͝ڂ΢ɟڂ͝ǵ΢ڂɟǵ̿ˍʡɟ̿հڂʡͮ՟͝ڂʡ˪̵́̿ͮǵ˱ͮڂͮ́ڂͮ́̿͝ɟڂʡͮڂʡ˱ ͮʎɟڂɟΞɟ˱ͮڂͮ́ڂȻɟڂǵȻˍɟڂͮ́ڂ̿ɟȻͽʡˍɎڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂͮ͝ǵͮɟڂ΢ʎɟ˱ڂ˱ɟɟɎɟɎձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԅ Ėɟͮ՟͝ڂͮǵ˅ɟڂǵڂˍ́́˅ڂǵͮڂǵ˱́ͮʎɟ̿ڂɟΞɟ˱ͮհڂͮʎɟڂ ڂɟΞɟ˱ͮմ @ɟ͝ʡɎɟ͝ڂ˅ɟɟ̵ʡ˱ʄڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟڂɂǵ̿ͮ՟͝ڂƣƣÄSڂǵ˱Ɏڂʡͮ͝ڂ́΢˱ڂƣƣÄSհڂ˱́ͮɟڂͮʎǵͮ ΢ɟ՟̿ɟڂǵˍ́͝ڂͮ́̿͝ʡ˱ʄڂͮʎɟڂɂͽ̿̿ɟ˱ͮڂ̵̿ʡɂɟڂǵ˱Ɏڂ˱́ͮڂʽͽͮ͝ڂǵڂ̿ɟɿɟ̿ɟ˱ɂɟڂͮ́ڂͮʎɟڂ̵̿́Ɏͽɂͮ ʡͮ͝ɟˍɿձڂÄ˪ǵʄʡ˱ɟڂΰ́ͽ՟̿ɟڂǵɎɎʡ˱ʄڂǵ˱ڂʡͮɟ˪ڂͮ́ڂǵڂɂǵ̿ͮڂͮʎǵͮڂʎǵ͝ڂǵڂɎʡ͝ɂ́ͽ˱ͮɟɎڂ̵̿ʡɂɟհ ΢ʎʡɂʎڂʡ͝ڂɂʎǵ˱ʄɟɎڂȻΰڂǵ˱ڂǵɎ˪ʡ˱ڂ̿ʡʄʎͮڂǵɿͮɟ̿ڂΰ́ͽ՟ΞɟڂǵɎɎɟɎڂʡͮձڂǓ́ͽڂͮ͝ʡˍˍڂ΢ǵ˱ͮ ͮʎɟڂ́ˍɎڂ̵̿ʡɂɟڂͮ́ڂȻɟڂͽ͝ɟɎڂǵͮڂɂʎɟɂ˅́ͽͮձڂͮڂˍɟǵͮ͝մڂͮʎǵͮ՟͝ڂͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ͽˍɟڂÄ՟Ξɟ ɟͮ͝ǵȻˍʡ͝ʎɟɎڂɿ́̿ڂͮʎʡ͝ڂɟΫǵ˪̵ˍɟձڂÄͮڂ˪ʡʄʎͮڂȻɟڂͮʎǵͮڂͮʎɟ̿ɟڂǵ̿ɟڂɟΞɟ˱ڂ˪́̿ɟ ɂ́˪̵ˍɟΫڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ͽˍɟ͝ڂʡ˱ڂ̿ɟǵˍڂˍʡɿɟհڂ΢ʎʡɂʎڂʡ͝ڂ΢ʎΰڂͮʎɟڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄ ͝ɟ͝͝ʡ́˱͝ڂǵ̿ɟڂ́͝ڂʡ˪̵́̿ͮǵ˱ͮձڂ@ΰڂͮǵˍ˅ʡ˱ʄڂǵȻ́ͽͮڂͮʎɟڂǵ̵̵ˍʡɂǵͮʡ́˱ڂɿˍ́΢ڂ΢ʡͮʎڂΰ́ͽ̿ ɂˍʡɟ˱ͮհڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂ̿ͽˍɟ͝ڂǵ̿ɟڂȻɟʡ˱ʄڂɎʡ͝ɂͽ͝͝ɟɎڂǵ˱ɎڂȻɟɂ́˪ɟڂɂˍɟǵ̿ڂȻɟɿ́̿ɟ ǵɂͮͽǵˍˍΰڂ΢̿ʡͮʡ˱ʄڂɂ́Ɏɟձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԆ ĩɟΫͮհڂ΢ɟڂ˱ɟɟɎڂǵڂ΢ǵΰڂɿ́̿ڂ́ͽ̿ڂɟΞɟ˱ͮ͝ڂͮ́ڂȻɟڂɎʡ̵͝ǵͮɂʎɟɎڂǵ˱Ɏڂͮ́̿͝ɟɎձ żɟ˪ɟ˪Ȼɟ̿ڂ́ͽ̿ڂǵɂͮʡ́˱ڂɂˍǵ͝͝ɟ͝ԬڂƗʎǵͮ՟͝ڂ΢ʎɟ̿ɟڂ΢ɟ՟ˍˍڂ˱ɟɟɎڂͮ́ڂ˪ǵ˅ɟڂ́͝˪ɟ ɂʎǵ˱ʄɟ͝ձڂ́̿ڂɟΫǵ˪̵ˍɟհڂʎɟ̿ɟ՟͝ڂͮʎɟڂǵɂͮʡ́˱ڂͮ́ڂʡ˱ʡͮʡǵˍʡφɟڂǵڂɂǵ̿ͮմ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԇ Ɨʎɟ̿ɟڂǵ̿ɟڂǵڂɿɟ΢ڂʡ˱ͮɟ̿ɟͮ͝ʡ˱ʄڂͮʎʡ˱ʄ͝ڂʄ́ʡ˱ʄڂ́˱հڂ́͝ڂˍɟͮ՟͝ڂʄ́ڂͮʎ̿́ͽʄʎڂͮʎɟ˪ڂͮ͝ɟ̵ Ȼΰڂͮ͝ɟ̵ձ Sʡ̵͝ǵͮɂʎʡ˱ʄڂͮʎɟڂɟΞɟ˱ͮ ǆɟ՟̿ɟڂɂǵˍˍʡ˱ʄڂ հڂǵڂ˪ɟͮʎ́Ɏڂͮʎǵͮ՟͝ڂ̵̿́ΞʡɎɟɎڂ́˱ڂͮʎɟ ڂɂˍǵ͝͝ڂȻΰڂͮʎɟڂ̵ǵɂ˅ǵʄɟձڂƗʎʡ͝ڂʡ͝ڂ˱́ͮڂͮʎɟڂȻɟͮ͝ڂ΢ǵΰڂͮ́ڂɎʡ̵͝ǵͮɂʎ ǵ˱Ɏڂͮ́̿͝ɟڂɟΞɟ˱ͮ͝հڂǵ˱Ɏڂ΢ɟ՟̿ɟڂ́˱ˍΰڂɎ́ʡ˱ʄڂͮʎʡ͝ڂͮɟ˪̵́̿ǵ̿ʡˍΰձڂÄ˱ڂˍǵͮɟ̿ڂɂʎǵ̵ͮɟ̿͝հ ΢ɟ՟ˍˍڂɎʡ͝ɂ́Ξɟ̿ڂȻɟͮͮɟ̿ڂ΢ǵΰ͝ڂͮ́ڂʎǵ˱ɎˍɟڂͮʎɟڂɟΞɟ˱ͮڂɿˍ́΢հڂǵ˱Ɏڂ΢ɟ՟ˍˍڂ̿ɟɿǵɂͮ́̿ڂͮʎʡ͝ ɟΫǵ˪̵ˍɟڂǵɂɂ́̿Ɏʡ˱ʄˍΰձ żɟͮͽ̿˱ʡ˱ʄڂǵڂɂǵ̿ͮ ǆʎɟ̿ɟΞɟ̿ڂ΢ɟڂͽ͝ɟڂͮʎʡ͝ڂ ڂǵɂͮʡ́˱հڂɂʎǵ˱ɂɟ͝ڂǵ̿ɟڂ΢ɟ՟ˍˍڂ΢ǵ˱ͮڂͮ́ Ɏ́ڂ́͝˪ɟͮʎʡ˱ʄڂ΢ʡͮʎڂͮʎɟڂɂǵ̿ͮڂǵɿͮɟ̿ڂʡͮ՟͝ڂʡ˱ʡͮʡǵˍʡφɟɎձڂÄ˪ǵʄʡ˱ɟڂͮʎʡ͝ڂǵɂͮʡ́˱ڂʡ͝ڂͽ͝ɟɎ ʡ˱ڂǵڂɂ́˱ͮ̿́ˍˍɟ̿հڂǵ˱Ɏڂ΢ɟ՟Ɏڂˍʡ˅ɟڂͮ́ڂ͝ɟ˱Ɏڂͮʎɟڂɂǵ̿ͮڂƣƣÄSڂǵ˱Ɏڂͮ͝ǵͮͽ͝ڂȻǵɂ˅ڂͮ́ڂͮʎɟ ɂͽͮ́͝˪ɟ̿ձ żɟ˪ɟ˪Ȼɟ̿ڂͮʎǵͮڂ ڂʡ͝ڂǵڂ̵̿́ʽɟɂͮʡ́˱հڂǵڂ͝ʡɎɟڂɟɿɿɟɂͮڂ́ɿڂͮʎɟڂɟΞɟ˱ͮڂԲ΢ɟ՟ˍˍڂͮǵ˅ɟ ǵڂˍ́́˅ڂǵͮڂʡͮڂʡ˱ڂɎɟ̵ͮʎڂʡ˱ڂǵڂ˪ʡ˱ͽͮɟԳձڂ@ɟʡ˱ʄڂǵڂ̵̿́ʽɟɂͮʡ́˱ڂ˪ɟǵ˱͝ڂͮʎǵͮڂ΢ɟ՟̿ɟڂ́˱ˍΰ ǵȻˍɟڂͮ́ڂʡ˪˪ɟɎʡǵͮɟˍΰڂ̿ɟͮͽ̿˱ڂǵڂ ڂɿ̿́˪ڂͮʎʡ͝ڂǵɂͮʡ́˱ڂʡɿڂ΢ɟڂ˅˱́΢ڂͮʎǵͮڂɟΞɟ˱ͮ͝ ǵ̿ɟڂʎǵ˱ɎˍɟɎڂʡ˪˪ɟɎʡǵͮɟˍΰڂ΢ʎɟ˱ڂɎʡ̵͝ǵͮɂʎɟɎձڂ͝ڂ΢ɟ՟ˍˍڂ͝ɟɟڂˍǵͮɟ̿ڂʡ˱ڂͮʎʡ͝ڂȻ́́˅հ ɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂɎɟ͝ʡʄ˱ڂʡ͝ڂǵڂ͝ͽʡͮǵȻˍɟڂͮɟɂʎ˱ʡ̻ͽɟڂͮ́ڂȻͽʡˍɎڂǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ ͝ΰͮ͝ɟ˪͝ڂ́̿ڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪͝ڂͮʎǵͮڂɂ́˪˪ͽ˱ʡɂǵͮɟڂ΢ʡͮʎڂɟǵɂʎڂ́ͮʎɟ̿ڂʡ˱ڂǵ˱ ǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ڂ΢ǵΰձڂÄ˱ڂͮʎ́͝ɟڂɂǵ͝ɟ͝հڂ΢ɟڂ΢́˱՟ͮڂȻɟڂǵȻˍɟڂͮ́ڂɟ˱͝ͽ̿ɟڂͮʎǵͮڂͮʎɟ ̵̿́ʽɟɂͮʡ́˱ڂɟΫʡͮ͝͝ڂʡ˪˪ɟɎʡǵͮɟˍΰڂǵɿͮɟ̿ڂͮʎɟڂɟΞɟ˱ͮڂ΢ǵ͝ڂɎʡ̵͝ǵͮɂʎɟɎձ ́̿ڂ˱́΢հڂ΢ɟ՟ˍˍڂǵ͝͝ͽ˪ɟڂͮʎǵͮڂ΢ɟ՟̿ɟڂ΢́̿˅ʡ˱ʄڂʡ˱ڂǵڂ͝ΰ˱ɂʎ̿́˱́ͽ͝ڂ͝ΰͮ͝ɟ˪ڂǵ˱Ɏ ͮʎǵͮڂǵˍˍڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂʎǵ˱ɎˍɟɎڂʡ˪˪ɟɎʡǵͮɟˍΰձڂƗʎʡ͝ڂǵˍˍ́΢͝ڂͽ͝ڂͮ́ڂ̿ɟͮͽ̿˱ڂǵڂ Ɏʡ̿ɟɂͮˍΰڂɿ̿́˪ڂ́ͽ̿ڂǵɂͮʡ́˱ձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԉ ǆʎǵͮڂ΢ɟڂʎǵΞɟ˱՟ͮڂɎʡ͝ɂͽ͝͝ɟɎڂΰɟͮڂʡ͝ڂʎ́΢ڂ͝ͽɂʎڂǵڂ̵̿́ʽɟɂͮʡ́˱ڂʡ͝ڂǵɂͮͽǵˍˍΰڂ˪ǵɎɟ ǵɿͮɟ̿ڂǵ˱ڂɟΞɟ˱ͮڂ΢ǵ͝ڂɎʡ̵͝ǵͮɂʎɟɎձ ڂ̵̿́ʽɟɂͮʡ́˱ڂʡ͝ڂǵڂɎǵͮǵȻǵ͝ɟڂͮǵȻˍɟڂԲ́̿ڂǵ˱ΰڂ́ͮʎɟ̿ڂ΢ǵΰڂ́ɿڂͮ́̿͝ʡ˱ʄڂɎǵͮǵԳڂͮʎǵͮ ̿ɟ̵̿ɟ͝ɟ˱ͮ͝ڂ́˱ɟڂ΢ǵΰڂ́ɿڂˍ́́˅ʡ˱ʄڂǵͮڂͮʎɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ձڂÄͮڂɎ́ɟ͝˱՟ͮڂʎǵΞɟڂͮ́ڂȻɟ ͮʎɟڂ́˱ˍΰڂ΢ǵΰնڂʡͮ՟͝ڂʽͽͮ͝ڂ́˱ɟڂʡ˱ͮɟ̵̿̿ɟͮǵͮʡ́˱ڂ́ɿڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎձڂÄ˱ ͮʎʡ͝ڂɂǵ͝ɟڂ΢ɟ՟ˍˍڂɂǵˍˍڂͮʎɟڂ̵̿́ʽɟɂͮʡ́˱ڂͮʎɟڂ ձڂƉʡ˱ɂɟڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂͮ́̿͝ɟ ̵̿́ʽɟɂͮʡ́˱͝ڂʡ˱ڂǵڂɎǵͮǵȻǵ͝ɟհڂͮʎɟΰڂ΢ʡˍˍڂȻɟڂ˱́̿˪ǵˍڂ^ˍ̻́ͽɟ˱ͮڂ˪́Ɏɟˍ͝ڂǵ͝ڂΰ́ͽ՟Ɏ ˅˱́΢ڂͮʎɟ˪ڂʡ˱ڂǵڂͮΰ̵ʡɂǵˍڂĖǵ̿ǵΞɟˍڂǵ̵̵ˍʡɂǵͮʡ́˱ձڂĩ́̿˪ǵˍհڂȻͽͮڂ΢ʡͮʎڂ́˱ɟ Ɏʡɿɿɟ̿ɟ˱ɂɟմڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟڂȻǵ͝ɟɎڂ́˱ڂͮʎɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪հڂǵ˱Ɏڂ΢ɟ՟̿ɟڂ˱́ͮ ǵˍˍ́΢ɟɎڂͮ́ڂ˪ǵ˅ɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂͮʎɟ˪ڂɿ̿́˪ڂ́ͽͮ͝ʡɎɟڂͮʎǵͮڂͮ̿͝ɟǵ˪ձڂżɟ˪ɟ˪Ȼɟ̿մ ɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎԨڂÄ˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝մڂɟΞɟ̿ΰڂɂʎǵ˱ʄɟڂͮ́ڂ́ͽ̿ ̵̿́ʽɟɂͮʡ́˱͝ڂ͝ʎ́ͽˍɎڂȻɟڂǵڂ͝ʡɎɟڂɟɿɿɟɂͮڂ́ɿڂɟΞɟ˱ͮ͝ձ Ɨ́ڂ̵̿ɟΞɟ˱ͮڂͽ͝ڂɿ̿́˪ڂɿ́̿ʄɟͮͮʡ˱ʄڂͮʎʡ͝ڂ̿ͽˍɟհڂͮʎɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̵ǵɂ˅ǵʄɟ ʡ˱ͮ̿́Ɏͽɂɟ͝ڂǵڂ˱ɟ΢ڂɂˍǵ͝͝ڂɂǵˍˍɟɎڂ ձڂƗʎʡ͝ڂɂˍǵ͝͝ڂɟΫͮɟ˱Ɏ͝ڂɿ̿́˪ Ėǵ̿ǵΞɟˍ՟͝ڂ^ˍ̻́ͽɟ˱ͮڂ˪́Ɏɟˍ͝ڂǵ͝ڂ΢ɟڂ˅˱́΢ڂͮʎɟ˪հڂ΢ʡͮʎڂͮʎɟڂɟΫɂɟ̵ͮʡ́˱ڂͮʎǵͮڂʡͮ ̵̿ɟΞɟ˱ͮ͝ڂΰ́ͽڂɿ̿́˪ڂ͝ǵΞʡ˱ʄڂɎǵͮǵڂɎʡ̿ɟɂͮˍΰڂͮ́ڂͮʎɟ˪ڂՌڂÄ՟ˍˍڂ͝ʎ́΢ڂΰ́ͽڂʎ́΢ڂͮʎɟΰ ǵ̿ɟڂͽ͝ɟɎڂʡ˱ڂǵڂ˪́˪ɟ˱ͮձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԊ Ėɟͮ՟͝ڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂ΢ʎǵͮڂͮʎɟڂɂǵ̿ͮڂ̵̿́ʽɟɂͮʡ́˱ڂʡͮ͝ɟˍɿڂ΢́ͽˍɎڂˍ́́˅ڂˍʡ˅ɟմ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԋ ͝ڂΰ́ͽڂɂǵ˱ڂ͝ɟɟհڂǵڂ˱́̿˪ǵˍڂ^ˍ̻́ͽɟ˱ͮڂ˪́Ɏɟˍձڂĩ́ͮɟڂͮʎǵͮڂÄ՟Ξɟڂǵˍ́͝ڂǵɎɎɟɎڂͮʎɟ ̵̵̿́ɟ̿ͮΰڂɎ́ɂڂȻˍ́ɂ˅͝ڂɿ́̿ڂɂ́˱Ξɟ˱ʡɟ˱ɂɟձڂÄɿڂΰ́ͽ՟̿ɟڂͽ˱͝ͽ̿ɟڂǵȻ́ͽͮڂͮʎǵͮ ڂɂˍǵ͝͝հڂΰ́ͽڂɂǵ˱ڂ̿ɟǵɎڂǵȻ́ͽͮڂʡͮڂʡ˱ڂͮʎɟڂɎ́ɂͽ˪ɟ˱ͮǵͮʡ́˱ڂ́ɿ ڂ́̿ڂʡ˱ڂĖǵ̿ǵΞɟˍڂ@ɟΰ́˱ɎڂHżƣSնڂʡ˱ڂ͝ʎ́̿ͮڂʡͮ՟͝ڂǵ ɂˍǵ͝͝ڂͮʎǵͮڂɟ˱ɂǵ̵͝ͽˍǵͮɟ͝ڂǵˍˍڂͮ͝ǵͮɟՈ̿ɟˍǵͮɟɎڂˍ́ʄʡɂڂɿ́̿ڂǵڂ ձ Ɨʎɟڂ˪ʡʄ̿ǵͮʡ́˱ڂ́ɿڂ́ͽ̿ڂ̵̿́ʽɟɂͮʡ́˱ڂˍ́́˅͝ڂˍʡ˅ɟڂͮʎʡ͝մ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԍ ĩ́΢ڂͮʎǵͮڂ΢ɟڂʎǵΞɟڂǵڂ̵ˍǵɂɟڂͮ́ڂͮ́̿͝ɟڂɎǵͮǵհڂ΢ɟ՟ˍˍڂ˱ɟɟɎڂǵڂ̵ˍǵɂɟڂͮ́ڂʎ́́˅ڂʡ˱ͮ́ ͮʎɟڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂǵɂͮͽǵˍˍΰڂ͝ǵΞɟڂͮʎɟڂ̵̿́ʽɟɂͮʡ́˱ձڂƗʎɟڂɂˍǵ͝͝ɟ͝ڂ̿ɟ̵́͝˱͝ʡȻˍɟڂɿ́̿ ˍʡͮ͝ɟ˱ʡ˱ʄڂͮ́ڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ̵̿́ʽɟɂͮʡ˱ʄڂɎǵͮǵڂʡ˱ͮ́ڂͮʎɟڂɎǵͮǵȻǵ͝ɟڂǵ̿ɟڂɂǵˍˍɟɎ ̵̿́ʽɟɂͮ́̿͝մ Sɟ̵ɟ˱Ɏʡ˱ʄڂ́˱ڂʎ́΢ڂͮʎɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̵ǵɂ˅ǵʄɟڂʡ͝ڂɂ́˱ɿʡʄͽ̿ɟɎհڂʡͮڂɂǵ˱ ǵͽͮ́˪ǵͮʡɂǵˍˍΰڂɎʡ͝ɂ́Ξɟ̿ڂ̵̿́ʽɟɂͮ́̿͝ڂǵ˱Ɏڂʎ́́˅ڂͮʎɟ˪ڂͽ̵ڂǵ͝ڂˍʡͮ͝ɟ˱ɟ̿͝ڂͮ́ ɟΞɟ˱ͮ͝ձڂÄ˱ڂͮʎʡ͝ڂɂǵ͝ɟڂΰ́ͽڂɂǵ˱ڂǵ͝͝ͽ˪ɟڂͮʎǵͮڂ ڂʡ͝ڂǵͽͮ́˪ǵͮʡɂǵˍˍΰ ̿ɟʄʡͮ͝ɟ̿ɟɎڂǵ͝ڂǵڂˍʡͮ͝ɟ˱ɟ̿ڂɂˍǵ͝͝հڂǵ˱Ɏڂͮʎǵͮڂ ڂ΢ʡˍˍڂȻɟڂɂǵˍˍɟɎ ΢ʎɟ˱ɟΞɟ̿ڂǵڂ ڂɟΞɟ˱ͮڂʡ͝ڂɎʡ̵͝ǵͮɂʎɟɎձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԎ Ėɟͮ՟͝ڂ˱́ͮɟڂǵڂɿɟ΢ڂͮʎʡ˱ʄ͝ձ ǆ̿ʡͮǵȻˍɟڂ̵̿́ʽɟɂͮʡ́˱͝ Ėʡ˅ɟڂÄڂ͝ǵʡɎڂȻɟɿ́̿ɟհڂ̵̿́ʽɟɂͮʡ́˱͝ڂȻΰڂɎɟɿǵͽˍͮڂɂǵ˱՟ͮڂȻɟڂ΢̿ʡͮͮɟ˱ڂͮ́ڂǵ͝ڂǵڂ͝ǵɿɟͮΰ ˪ɟɂʎǵ˱ʡ͝˪ձڂƗʎɟڂ́˱ˍΰڂ̵ˍǵɂɟڂΰ́ͽڂ͝ʎ́ͽˍɎڂ˪ǵ˅ɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ̵̿́ʽɟɂͮʡ́˱͝ڂʡ͝ ΢ʡͮʎʡ˱ڂ̵̿́ʽɟɂͮ́̿͝ձڂƗʎʡ͝ڂʡ͝ڂ΢ʎΰڂΰ́ͽڂ˱ɟɟɎڂͮ́ڂɟΫ̵ˍʡɂʡͮˍΰڂɂǵˍˍڂ ڂ́˱ ͮʎɟڂɂǵ̿ͮնڂ́ͮʎɟ̿΢ʡ͝ɟڂΰ́ͽ՟Ɏڂʄɟͮڂǵ˱ڂɟ̿̿́̿ڂ΢ʎɟ˱ڂͮ̿ΰʡ˱ʄڂͮ́ڂ͝ǵΞɟڂʡͮձ Ɖͮ́̿ʡ˱ʄڂɎǵͮǵ ˍ́͝հڂ˱́ͮɟڂͮʎǵͮڂ΢ɟ՟̿ɟڂ˱́ͮڂʄɟ˱ɟ̿ǵͮʡ˱ʄڂǵ˱ΰڂ˱ɟ΢ڂɎǵͮǵڂˍʡ˅ɟڂÄS͝ڂ́̿ڂƣƣÄS͝ڂʡ˱ ̵̿́ʽɟɂͮʡ́˱͝մڂͮʎɟڂɟΞɟ˱ͮڂʡ͝ڂͮʎɟڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎհڂǵ˱Ɏڂʡͮڂɂ́˱ͮǵʡ˱͝ڂͮʎɟڂƣƣÄSڂɿ́̿ ͮʎʡ͝ڂɂǵ̿ͮձڂƗʎɟڂ͝ǵ˪ɟڂʄ́ɟ͝ڂɿ́̿ڂ մڂ΢ɟ՟̿ɟڂ˱́ͮڂʄɟ˱ɟ̿ǵͮʡ˱ʄڂǵ ͮʡ˪ɟͮ͝ǵ˪̵ڂ΢ʎɟ˱ڂɂ̿ɟǵͮʡ˱ʄڂͮʎɟڂ̵̿́ʽɟɂͮʡ́˱ձڂƗʎɟڂɂǵ̿ͮڂ΢ǵ͝ڂɂ̿ɟǵͮɟɎڂͮʎɟ ˪́˪ɟ˱ͮڂͮʎɟڂɟΞɟ˱ͮڂ΢ǵ͝ڂɎʡ̵͝ǵͮɂʎɟɎհڂ˱́ͮڂ΢ʎɟ˱ڂ́˱ɟڂ́ɿڂʡͮ͝ڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂ΢ɟ̿ɟ ʎǵ˱ɎˍɟɎձ Ä˪ǵʄʡ˱ɟڂʡɿڂ΢ɟڂͮʎ̿ɟ΢ڂǵ΢ǵΰڂͮʎʡ͝ڂ ڂ̵̿́ʽɟɂͮʡ́˱ڂǵ˱Ɏڂ̿ɟȻͽʡˍͮڂʡͮڂͮ΢́ڂ΢ɟɟ˅͝ ǵɿͮɟ̿ڂͮʎɟڂɂǵ̿ͮڂ΢ǵ͝ڂǵɂͮͽǵˍˍΰڂʡ˱ʡͮʡǵˍʡφɟɎձڂǆɟ՟Ɏڂͮ͝ʡˍˍڂ΢ǵ˱ͮڂʡͮ͝ڂ ڂɎǵͮɟ ͮ́ڂȻɟڂ΢ʎɟ˱ɟΞɟ̿ڂͮʎɟڂɟΞɟ˱ͮڂ΢ǵ͝ڂ́̿ʡʄʡ˱ǵˍˍΰڂɎʡ̵͝ǵͮɂʎɟɎհڂ˱́ͮڂ΢ʎɟ˱ڂͮʎɟ ̵̿́ʽɟɂͮʡ́˱ڂ΢ǵ͝ڂ̿ɟȻͽʡˍͮձ żɟȻͽʡˍɎʡ˱ʄڂ̵̿́ʽɟɂͮʡ́˱͝ Ä՟Ξɟڂǵˍ̿ɟǵɎΰڂ˪ɟ˱ͮʡ́˱ɟɎڂգ̿ɟȻͽʡˍɎʡ˱ʄڂ̵̿́ʽɟɂͮʡ́˱͝դڂ͝ɟΞɟ̿ǵˍڂͮʡ˪ɟ͝հڂȻͽͮڂÄڂʎǵΞɟ˱՟ͮ ɟΫ̵ˍǵʡ˱ɟɎڂʎ́΢ڂʡͮڂ΢́̿˅͝ڂΰɟͮձڂǆɟ՟ˍˍڂɎʡ͝ɂͽ͝͝ڂͮʎʡ͝ڂʡ˱ڂͮʎɟڂ˱ɟΫͮڂɂʎǵ̵ͮɟ̿ձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԏ @ɟɿ́̿ɟڂɟ˱Ɏʡ˱ʄڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿հڂˍɟͮ՟͝ڂˍ́́˅ڂǵͮڂ́˱ɟڂ˪́̿ɟڂ̵̿́ʽɟɂͮʡ́˱մڂͮʎɟڂ́˱ɟڂɿ́̿ ǵɎɎʡ˱ʄڂǵڂɂǵ̿ͮڂʡͮɟ˪ձڂ^Ξɟ̿ΰڂͮʡ˪ɟڂǵڂɂǵ̿ͮڂʡͮɟ˪ڂʡ͝ڂǵɎɎɟɎհڂ΢ɟڂ͝ʎ́ͽˍɎڂǵɎɎڂǵڂ̿́΢ ʡ˱ڂͮʎɟڂ ڂͮǵȻˍɟڂǵ˱Ɏڂˍʡ˱˅ڂʡͮڂͮ́ڂͮʎɟڂɂǵ̿ͮհڂȻͽͮڂ΢ɟڂ͝ʎ́ͽˍɎڂǵˍ́͝ڂͽ̵Ɏǵͮɟ ͮʎɟڂɂǵ̿ͮ՟͝ڂͮ́ͮǵˍڂ̵̿ʡɂɟձڂǆɟڂɂ́ͽˍɎڂɂǵˍɂͽˍǵͮɟڂͮʎʡ͝ڂ˅ʡ˱Ɏڂ́ɿڂʡ˱ɿ́̿˪ǵͮʡ́˱ڂ́˱ڂͮʎɟڂɿˍΰ ΢ʎɟ˱ɟΞɟ̿ڂ΢ɟ՟̿ɟڂ΢́̿˅ʡ˱ʄڂ΢ʡͮʎڂǵڂɂǵ̿ͮհڂȻͽͮڂÄ՟Ɏڂ͝ǵΰڂʡͮ՟͝ڂȻɟͮͮɟ̿ڂͮ́ڂͮ́̿͝ɟڂʡͮڂʡ˱ڂͮʎɟ ɎǵͮǵȻǵ͝ɟڂʡ˱ͮ͝ɟǵɎձڂ ǵΞʡ˱ʄڂͮʎʡ͝ڂ˅ʡ˱Ɏڂ́ɿڂʡ˱ɿ́̿˪ǵͮʡ́˱ڂǵˍˍ́΢͝ڂͽ͝ڂͮ́ڂ̻ͽɟ̿ΰڂʡͮ Ɏʡ̿ɟɂͮˍΰڂʡ˱ڂͮʎɟڂɎǵͮǵȻǵ͝ɟڂǵ˱Ɏڂʎǵ͝ڂΞɟ̿ΰڂˍʡͮͮˍɟڂʡ˪̵ǵɂͮڂ́˱ڂ́ͽ̿ڂɂ́Ɏɟձ Ä˱ڂɟ͝͝ɟ˱ɂɟհڂ΢ɟڂɂ́ͽˍɎڂ͝ǵΰڂͮʎɟ̿ɟڂǵ̿ɟڂͮ΢́ڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂ΢ʎɟ˱ڂǵɎɎʡ˱ʄڂǵ˱ڂʡͮɟ˪ ͮ́ڂǵڂɂǵ̿ͮմڂͮʎɟڂɂǵ̿ͮڂʡͮɟ˪ڂʡͮ͝ɟˍɿڂ͝ʎ́ͽˍɎڂȻɟڂǵɎɎɟɎհڂǵ˱Ɏڂͮʎɟڂɂǵ̿ͮ՟͝ڂ̵̿ʡɂɟڂ͝ʎ́ͽˍɎ Ȼɟڂͽ̵ɎǵͮɟɎձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԋԐ Ɖʡ˱ɂɟڂ ڂʡ͝ڂǵ˱́ͮʎɟ̿ڂ̵̿́ʽɟɂͮʡ́˱հڂ΢ɟ՟ˍˍڂǵɎɎڂǵڂɎɟɎʡɂǵͮɟɎ ڂɿ́̿ڂʡͮձڂƗʎʡ͝ڂ̵̿́ʽɟɂͮ́̿ڂɎ́ɟ͝˱՟ͮڂɎ́ڂ˪ͽɂʎڂȻɟ͝ʡɎɟ͝ڂͮ́̿͝ʡ˱ʄ ͮʎɟڂɎǵͮǵڂɿ̿́˪ڂͮʎɟڂ ڂɟΞɟ˱ͮڂǵ͝ڂǵڂ̵̿́ʽɟɂͮʡ́˱ڂʡ˱ڂͮʎɟڂɎǵͮǵȻǵ͝ɟմ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԍԅ ƣ̵Ɏǵͮɟ͝ڂͮ́ڂͮʎɟڂ ڂ͝ʎ́ͽˍɎڂȻɟڂʎǵ˱ɎˍɟɎڂȻΰڂ́ͽ̿ڂ մ ɟ̿ɟڂ΢ɟڂɂǵ˱ڂ͝ɟɟڂǵڂʄˍʡ˪̵͝ɟڂ́ɿڂͮʎɟڂ̵́΢ɟ̿ڂ́ɿڂͮʎɟڂʡ˱Ɏʡ̿ɟɂͮڂ˱ǵͮͽ̿ɟڂ́ɿڂɟΞɟ˱ͮՈ Ɏ̿ʡΞɟ˱ڂǵ̿ɂʎʡͮɟɂͮͽ̿ɟ͝ձڂǆɟڂɎʡɎ˱՟ͮڂ˱ɟɟɎڂ́˱ɟڂˍǵ̿ʄɟڂɂˍǵ͝͝ڂͮʎǵͮڂ˅˱́΢͝ڂǵȻ́ͽͮڂǵˍˍ ͮʎɟڂͮ͝ɟ̵͝ڂͮʎɟ̿ɟڂǵ̿ɟڂͮ́ڂǵɎɎʡ˱ʄڂǵڂɂǵ̿ͮڂʡͮɟ˪ձڂÄ˱ͮ͝ɟǵɎհڂ΢ɟڂɟ˱Ɏڂͽ̵ڂ΢ʡͮʎڂ͝ɟΞɟ̿ǵˍ ͝˪ǵˍˍڂǵ˱Ɏڂʡ́͝ˍǵͮɟɎڂˍʡͮ͝ɟ˱ɟ̿͝ڂͮʎǵͮڂʎǵ˱Ɏˍɟڂͮʎɟʡ̿ڂ̵͝ɟɂʡɿʡɂڂ̵ʡɟɂɟڂ́ɿڂͮʎɟڂ̵̿́ʄ̿ǵ˪ ɿˍ́΢ձ Ɨʎɟڂ˪́̿ɟڂΰ́ͽڂ΢́̿˅ڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂͮʎɟڂ˪́̿ɟڂΰ́ͽ՟ˍˍڂǵ̵̵̿ɟɂʡǵͮɟڂͮʎʡ͝ ȻɟʎǵΞʡ́ͽ̿ձڂÄͮ՟͝ڂǵ˱ڂɟΫͮ̿ɟ˪ɟˍΰڂɿˍɟΫʡȻˍɟڂ΢ǵΰڂͮ́ڂ˪́Ɏɟˍڂɂ́˪̵ˍɟΫڂɿˍ́΢͝ڂ΢ʎʡˍɟڂǵͮ ͮʎɟڂ͝ǵ˪ɟڂͮʡ˪ɟڂ˅ɟɟ̵ʡ˱ʄڂʡ˱ɎʡΞʡɎͽǵˍڂ̵ʡɟɂɟ͝ڂ́ɿڂͮʎɟڂ̵ͽφφˍɟڂ͝˪ǵˍˍڂǵ˱Ɏڂɂ́˱ɂʡ͝ɟձ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԍԆ Ä՟Ξɟڂǵˍ̿ɟǵɎΰڂ˪ɟ˱ͮʡ́˱ɟɎڂȻɟɿ́̿ɟڂͮʎǵͮڂΰ́ͽڂ͝ʎ́ͽˍɎڂǵʡ˪ڂͮ́ڂ́˱ˍΰڂͮ́̿͝ɟڂ͝ʡ˪̵ˍɟ Ξǵˍͽɟ͝ڂʡ˱ڂɟΞɟ˱ͮ͝ձڂĩ́ͮڂ́˱ˍΰڂͮ́ڂ˪ǵ˅ɟڂ͝ɟ̿ʡǵˍʡφʡ˱ʄڂͮʎɟ˪ڂɟǵ͝ʡɟ̿ڂȻͽͮڂǵˍ́͝ڂͮ́ ǵΞ́ʡɎڂʎǵΞʡ˱ʄڂͮ́ڂͮɟͮ͝ڂ͝ɟΞɟ̿ǵˍڂʄɟͮͮɟ̿͝ڂ́̿ڂͮ͝ǵͮʡɂڂɂ́˱ͮ̿͝ͽɂͮ́̿͝ձ Ɨʎɟ̿ɟڂǵ̿ɟհڂ́ɿڂɂ́ͽ̿͝ɟհڂɂǵ͝ɟ͝ڂ΢ʎɟ̿ɟڂͮʎ́͝ɟڂ˪ɟͮʎ́Ɏ͝ڂ̿ɟǵˍˍΰڂʎɟˍ̵ڂ́ͽͮհڂȻͽͮ ̿ɟ˪ɟ˪Ȼɟ̿ڂͮ́ڂ˅ɟɟ̵ڂͮʎɟ˪ڂǵͮڂǵڂ˪ʡ˱ʡ˪ͽ˪ձڂÄɿڂΰ́ͽ՟̿ɟڂǵɎɎʡ˱ʄڂǵ˱ΰڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰ ͮ́ڂΰ́ͽ̿ڂɟΞɟ˱ͮڂɂˍǵ͝͝ɟ͝հڂ˪ǵ˅ɟڂ͝ͽ̿ɟڂΰ́ͽڂ΢̿ʡͮɟڂǵڂͮɟͮ͝ڂɿ́̿ڂʡͮձڂÄͮ՟͝ڂͽ͝ͽǵˍˍΰڂ́˱ˍΰڂǵ ɿɟ΢ڂˍʡ˱ɟ͝ڂ́ɿڂɂ́Ɏɟմ


ԋձڂƉͮ́̿ʡ˱ʄڂǵ˱ɎڂŴ̿́ʽɟɂͮʡ˱ʄڂ^Ξɟ˱ͮ͝ ԍԇ Äɿڂΰ́ͽ՟̿ɟڂɿ́ˍˍ́΢ʡ˱ʄڂǵˍ́˱ʄհڂɿɟɟˍڂɿ̿ɟɟڂͮ́ڂʡ˪̵ˍɟ˪ɟ˱ͮڂͮʎɟڂ̿ɟ˪́Ξǵˍڂ́ɿڂɂǵ̿ͮڂʡͮɟ˪͝ ΰ́ͽ̿͝ɟˍɿձڂǆɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɟ˱Ɏڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂʎɟ̿ɟڂǵ˱Ɏڂɂ́˱ͮʡ˱ͽɟڂ΢ʡͮʎڂ˪́̿ɟ ǵɎΞǵ˱ɂɟɎڂ̵̿́ʽɟɂͮ́̿ڂͮɟɂʎ˱ʡ̻ͽɟ͝ڂʡ˱ڂͮʎɟڂ˱ɟΫͮڂ́˱ɟձ żɟʄǵ̿Ɏʡ˱ʄڂͮɟͮ͝ʡ˱ʄڂ̵̿́ʽɟɂͮ́̿͝հڂ΢ɟ՟ˍˍڂɿʡ̿ͮ͝ڂɂ́Ξɟ̿ڂͮʎɟ˪ڂ˪́̿ɟڂʡ˱ՈɎɟ̵ͮʎڂǵ˱Ɏ ˍ́́˅ڂǵͮڂͮɟͮ͝ʡ˱ʄڂͮʎɟ˪ڂǵɿͮɟ̿΢ǵ̿Ɏ͝ձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԍԉ ƣ̵ڂͽ˱ͮʡˍڂͮʎʡ͝ڂ̵́ʡ˱ͮհڂ΢ɟ՟Ξɟڂɂ́Ξɟ̿ɟɎڂͮʎɟڂͮɟɂʎ˱ʡɂǵˍڂȻǵ͝ʡɂ͝ڂ́ɿڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄմ ʎ́΢ڂͮ́ڂͮ́̿͝ɟڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ̵̿́ʽɟɂͮڂͮʎɟ˪ձڂÄͮڂ˪ʡʄʎͮڂˍɟǵΞɟڂΰ́ͽڂ΢́˱Ɏɟ̿ʡ˱ʄڂʡɿ ΢ɟ՟Ξɟڂǵɂͮͽǵˍˍΰڂʄǵʡ˱ɟɎڂ˪ͽɂʎڂȻΰڂͽ͝ʡ˱ʄڂǵ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂǵ̵̵̿́ǵɂʎձڂľ˱ڂͮʎɟ ͝ͽ̿ɿǵɂɟհڂʡͮڂ˪ʡʄʎͮڂ͝ɟɟ˪ڂˍʡ˅ɟڂ΢ɟ՟ΞɟڂǵɎɎɟɎڂ͝ɟΞɟ̿ǵˍڂ˪́̿ɟڂͮ͝ɟ̵͝ڂͮ́ڂǵɂʎʡɟΞɟڂͮʎɟ ͝ǵ˪ɟڂʄ́ǵˍձ Ɨʎǵͮڂ̵ɟ̿ɂɟ̵ͮʡ́˱ڂ΢ʡˍˍڂɂʎǵ˱ʄɟڂ΢ʡͮʎڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿մڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂˍ́́˅ڂǵͮڂ΢ʎǵͮ ǵڂ͝ʡ˪̵ˍɟڂɂ́˱ɂɟ̵ͮڂˍʡ˅ɟڂ̵̿́ʽɟɂͮ́̿͝ڂǵˍˍ́΢ڂͽ͝ڂͮ́ڂɎ́ձ ǵΞɟڂΰ́ͽڂɟΞɟ̿ڂʎǵɎڂǵڂɂˍʡɟ˱ͮڂǵ͝˅ڂǵȻ́ͽͮڂǵڂ˱ɟ΢ڂɿɟǵͮͽ̿ɟհڂ΢ʎɟ̿ɟڂΰ́ͽڂʎǵɎڂͮ́ڂͮɟˍˍ ͮʎɟ˪ڂʡͮڂ΢́ͽˍɎڂ́˱ˍΰڂ΢́̿˅ڂ́˱ڂɎǵͮǵڂͮʎǵͮ՟͝ڂǵɎɎɟɎڂǵɿͮɟ̿ڂͮʎɟڂɿɟǵͮͽ̿ɟڂ΢ǵ͝ Ɏɟ̵ˍ́ΰɟɎԬڂ˱ڂɟΫǵ˪̵ˍɟմڂʡ˪ǵʄʡ˱ɟڂΰ́ͽ̿ڂɂˍʡɟ˱ͮڂ΢ǵ˱ͮʡ˱ʄڂͮ́ڂɎ́ڂ́͝˪ɟڂʡ˱ՈɎɟ̵ͮʎ ǵ˱ǵˍΰ͝ʡ͝ڂ́˱ڂɂͽͮ́͝˪ɟ̿ڂȻɟʎǵΞʡ́ͽ̿ձڂġǵΰȻɟڂͮʎɟΰ՟Ɏڂˍʡ˅ɟڂͮ́ڂʡɎɟ˱ͮʡɿΰڂɂͽͮ́͝˪ɟ̿͝ ͮʎǵͮڂͮ́́˅ڂˍɟ͝͝ڂͮʎǵ˱ڂԆԅڂ˪ʡ˱ͽͮɟ͝ڂͮ́ڂɂʎɟɂ˅ڂ́ͽͮڂͮʎɟʡ̿ڂɂǵ̿ͮձڂĩ́΢հڂ΢ʎǵͮڂʡɿڂ΢ɟ ɎʡɎ˱՟ͮڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟڂɂʎɟɂ˅́ͽͮڂɎǵͮɟڂǵ˱Ɏڂͮʡ˪ɟڂΰɟͮԬڂǓ́ͽڂ΢́ͽˍɎڂ˱ɟɟɎڂͮ́ ǵɎɎڂǵڂ˱ɟ΢ڂɂʎɟɂ˅́ͽͮڂɎǵͮɟڂɿʡɟˍɎڂ́˱ڂͮʎɟڂɂǵ̿ͮհڂ΢ʎʡɂʎڂ΢́ͽˍɎڂȻɟڂ ڂɿ́̿ڂǵˍˍ ɂǵ̿ͮ͝ڂɟΫʡͮ͝ʡ˱ʄڂȻɟɿ́̿ɟڂͮʎʡ͝ڂɿɟǵͮͽ̿ɟձ ǆʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʎ́΢ɟΞɟ̿հڂ΢ɟ՟Ξɟڂʄ́ͮڂ˪́̿ɟڂɿˍɟΫʡȻʡˍʡͮΰձڂƗʎɟڂɿǵɂͮڂͮʎǵͮڂգǵ˱ ɟΞɟ˱ͮڂʎǵ̵̵ɟ˱ɟɎդڂʡ͝ڂʡ˱ɿ́̿˪ǵͮʡ́˱ڂͮʎǵͮ՟͝ڂͽ͝ͽǵˍˍΰڂ˪ʡ͝͝ʡ˱ʄڂʡ˱ڂǵڂͮ̿ǵɎʡͮʡ́˱ǵˍ ǵ̵̵ˍʡɂǵͮʡ́˱ڂ΢ʎɟ̿ɟڂΰ́ͽڂɎ́˱՟ͮڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂɟΞɟ̿ΰڂɂʎǵ˱ʄɟձڂ˱ڂɟΞɟ˱ͮՈ ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪հڂ́˱ڂͮʎɟڂ́ͮʎɟ̿ڂʎǵ˱Ɏհڂ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂ΢ʎɟ˱ڂɟΞɟ˱ͮ͝ڂ΢ɟ̿ɟ ́̿ʡʄʡ˱ǵˍˍΰڂɎʡ̵͝ǵͮɂʎɟɎձڂƗʎʡ͝ڂɟ͝͝ɟ˱ͮʡǵˍˍΰڂʄʡΞɟ͝ڂͽ͝ڂǵڂɂʎ̿́˱́ˍ́ʄʡɂǵˍڂˍ́ʄڂ́ɿ ɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԍԊ Ɖ́ڂ΢ʡͮʎ́ͽͮڂʎǵΞʡ˱ʄڂͮ́ڂɂʎǵ˱ʄɟڂͮʎɟڂɎǵͮǵȻǵ͝ɟڂ͝ɂʎɟ˪ǵհڂ΢ɟڂɂǵ˱ڂ́͝ˍΞɟڂ́ͽ̿ ɂˍʡɟ˱ͮ՟͝ڂ̵̿́Ȼˍɟ˪հڂȻɟɂǵͽ͝ɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɂǵ̵ͮͽ̿ɟ͝ڂͮʎɟڂɟ͝͝ɟ˱ɂɟڂ́ɿڂͮʡ˪ɟڂǵ͝ ΢ɟˍˍձڂ̿́˪ڂ˪ΰڂɟΫ̵ɟ̿ʡɟ˱ɂɟհڂʡͮ՟͝ڂͮʎ́͝ɟڂͮʡ˪ɟՈ͝ɟ˱͝ʡͮʡΞɟڂ̻ͽɟͮ͝ʡ́˱͝ڂͮʎǵͮڂ́ɿͮɟ˱ ́ɿɿɟ̿ڂͮʎɟڂ˪́ͮ͝ڂΞǵˍͽɟڂͮ́ڂͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ձڂƗʎɟΰڂǵˍˍ́΢ڂͽ͝ڂͮ́ڂ˪́˱ʡͮ́̿ڂǵ˱Ɏڂ̿ɟ̵́̿ͮ ́˱ڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂɿˍ́΢ڂͮʎ̿́ͽʄʎ́ͽͮڂͮʡ˪ɟڂǵ˱Ɏڂʎɟˍ̵ڂͽ͝ڂ˪ǵ˅ɟڂɎɟɂʡ͝ʡ́˱͝ Ȼǵ͝ɟɎڂ́˱ڂͮʎ́͝ɟڂ˪ɟͮ̿ʡɂ͝ڂǵɿͮɟ̿ڂͮʎɟڂɿǵɂͮ͝ձ Ɨ́ڂ́͝ˍΞɟڂ́ͽ̿ڂ̵̿́Ȼˍɟ˪ڂ́ɿڂɂͽͮ́͝˪ɟ̿͝ڂ΢ʡͮʎڂǵڂ̻ͽʡɂ˅ڂɂʎɟɂ˅́ͽͮհڂͮʎɟ̿ɟڂǵ̿ɟڂʡ˱ ɿǵɂͮڂͮ΢́ڂ́͝ˍͽͮʡ́˱͝մڂ΢ɟڂɂ́ͽˍɎڂɟʡͮʎɟ̿ڂǵɎɎڂǵڂɿʡɟˍɎڂ́˱ڂͮʎɟڂ ڂ̵̿́ʽɟɂͮʡ́˱հڂ́̿ ΢ɟڂɂ́ͽˍɎڂ˪ǵ˅ɟڂǵڂɎɟɎʡɂǵͮɟɎڂ̵̿́ʽɟɂͮʡ́˱ڂɿ́̿ڂͮʎʡ͝ڂ˅ʡ˱Ɏڂ́̿ڂ̿ɟ̵́̿ͮձڂĖɟͮ՟͝ڂͮ͝ǵ̿ͮ ΢ʡͮʎڂͮʎɟڂɿʡ̿ͮ͝ձ ľͽ̿ڂɂ́Ɏɟڂʡ͝ڂ̿ͽ˱˱ʡ˱ʄڂʡ˱ڂ̵̿́Ɏͽɂͮʡ́˱ڂǵ˱Ɏڂ΢ɟڂ˱ɟɟɎڂͮ́ڂǵɎɎڂǵڂ˱ɟ΢ڂɿʡɟˍɎڂͮ́ڂǵ˱ ɟΫʡͮ͝ʡ˱ʄڂͮǵȻˍɟձڂǆɟ՟Ɏڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂǵڂ˪ʡʄ̿ǵͮʡ́˱մ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԍԋ ĩɟΫͮհڂ΢ɟڂ˱ɟɟɎڂͮ́ڂ˪ǵ˅ɟڂ͝ͽ̿ɟڂͮʎʡ͝ڂɿʡɟˍɎڂʡ͝ڂ̵̿́ʽɟɂͮɟɎڂǵ͝ڂ΢ɟˍˍձڂĖɟͮ՟͝ڂʄ́ڂͮ́ڂ́ͽ̿ ձڂƗʎɟڂ ڂ˪ɟͮʎ́Ɏڂ΢ǵ͝ڂǵˍ̿ɟǵɎΰڂʡ˪̵ˍɟ˪ɟ˱ͮɟɎմ ĩ́΢ڂ΢ɟڂ˱ɟɟɎڂͮ́ڂ˅˱́΢ڂ΢ʎɟ˱ڂͮʎɟڂɟΞɟ˱ͮڂʎǵ̵̵ɟ˱ɟɎձڂľͽ̿ڂɟΞɟ˱ͮڂʡͮ͝ɟˍɿڂɎ́ɟ͝˱՟ͮ ˅ɟɟ̵ڂͮʎǵͮڂɎǵͮǵڂԲ͝ʡ˱ɂɟڂ΢ɟڂɎʡɎ˱՟ͮڂǵɎɎڂǵڂɿʡɟˍɎڂɿ́̿ڂʡͮԳհڂȻͽͮڂͮʎɟ̿ɟڂͮ͝ʡˍˍڂʡ͝ڂǵڂ΢ǵΰڂͮ́ Ɏɟͮɟ̿˪ʡ˱ɟڂʡͮ͝ڂɂ̿ɟǵͮʡ́˱ڂɎǵͮɟձڂǆʎɟ˱ɟΞɟ̿ڂǵ˱ڂɟΞɟ˱ͮڂʡ͝ڂ͝ɟ̿ʡǵˍʡφɟɎڂͮ́ڂͮʎɟ ɎǵͮǵȻǵ͝ɟհڂʡͮ՟͝ڂ΢̿ǵ̵̵ɟɎڂʡ˱ڂǵ˱ڂ ڂ˪́ɎɟˍڂՌڂǵڂ˱́̿˪ǵˍ ^ˍ̻́ͽɟ˱ͮڂ˪́ɎɟˍձڂÄͮڂɎ́ɟ͝˱՟ͮڂ́˱ˍΰڂͮ́̿͝ɟڂͮʎɟڂ͝ɟ̿ʡǵˍʡφɟɎڂɟΞɟ˱ͮڂͮʎ́ͽʄʎնڂʡͮڂǵˍ́͝ ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂ́͝˪ɟڂ˪ɟͮǵڂɎǵͮǵհڂʡ˱ɂˍͽɎʡ˱ʄڂʡͮ͝ڂɂ̿ɟǵͮʡ́˱ڂɎǵͮɟձڂÄɿڂ΢ɟڂɂǵ˱ ̿ɟͮ̿ʡɟΞɟڂͮʎɟڂͮ́̿͝ɟɎڂɟΞɟ˱ͮڂ˪́Ɏɟˍڂɿ́̿ڂͮʎʡ͝ڂɟΞɟ˱ͮհڂ΢ɟڂɂǵ˱ڂǵɂɂɟ͝͝ڂʡͮ͝ڂɎǵͮǵձ Ėͽɂ˅ʡˍΰڂɟΞɟ̿ΰڂɟΞɟ˱ͮڂɂˍǵ͝͝ڂǵͽͮ́˪ǵͮʡɂǵˍˍΰڂʄɟͮ͝ڂ́͝˪ɟڂ˪ɟͮǵڂɎǵͮǵڂǵͮͮǵɂʎɟɎڂͮ́ ʡͮհڂʡ˱ɂˍͽɎʡ˱ʄڂͮʎɟڂÄSڂͮʎǵͮ՟͝ڂͽ͝ɟɎڂͮ́ڂͮ́̿͝ɟڂʡͮڂʡ˱ڂͮʎɟڂɎǵͮǵȻǵ͝ɟձ Č˱́΢ʡ˱ʄڂǵˍˍڂ́ɿڂͮʎǵͮհڂ̿ɟͮ̿ʡɟΞʡ˱ʄڂͮʎɟڂͮ́̿͝ɟɎڂɟΞɟ˱ͮڂʡ͝ڂ˱́ͮʎʡ˱ʄڂ˪́̿ɟڂͮʎǵ˱ڂǵ ˱́̿˪ǵˍڂɎǵͮǵȻǵ͝ɟڂ̻ͽɟ̿ΰմ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԍԍ @̿ʡ˱ʄʡ˱ʄڂʡͮڂǵˍˍڂͮ́ʄɟͮʎɟ̿հڂ΢ɟ՟Ɏڂ̿ɟɿǵɂͮ́̿ڂ́ͽ̿ڂ̵̿́ʽɟɂͮ́̿ڂˍʡ˅ɟڂ́͝մ ́΢ɟΞɟ̿հڂ΢ɟ՟̿ɟڂ˱́ͮڂɎ́˱ɟڂΰɟͮԨڂÄɿڂ΢ɟ՟Ɏڂ̵ͽ͝ʎڂͮʎɟ͝ɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ̵̿́Ɏͽɂͮʡ́˱հ ͮʎɟΰڂ΢́ͽˍɎڂ́˱ˍΰڂǵɿɿɟɂͮڂɂǵ̿ͮ͝ڂͮʎǵͮڂ΢ɟ̿ɟڂɂʎɟɂ˅ɟɎڂ́ͽͮڂǵɿͮɟ̿ڂ́ͽ̿ڂɎɟ̵ˍ́ΰձ żɟ˪ɟ˪Ȼɟ̿ڂʎ́΢ڂÄڂɟΫ̵ˍǵʡ˱ɟɎڂͮʎǵͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɟ˱ǵȻˍɟ͝ڂͽ͝ڂͮ́ڂ̿ɟȻͽʡˍɎڂ́ͽ̿ ǵ̵̵ˍʡɂǵͮʡ́˱ڂͮ͝ǵͮɟڂɿ̿́˪ڂ͝ɂ̿ǵͮɂʎԬڂǆɟڂɂ́ͽˍɎڂɟ͝͝ɟ˱ͮʡǵˍˍΰڂͮʎ̿́΢ڂǵ΢ǵΰڂǵˍˍڂ́ɿڂ́ͽ̿ ɎǵͮǵհڂɟΫɂɟ̵ͮڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝հڂǵ˱Ɏڂ̿ɟȻͽʡˍɎڂɟΞɟ̿ΰͮʎʡ˱ʄڂǵʄǵʡ˱ձڂƗʎǵͮ՟͝ ɟΫǵɂͮˍΰڂ΢ʎǵͮڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɎ́մڂͮʎ̿́΢ʡ˱ʄڂǵ΢ǵΰڂǵˍˍڂɂǵ̿ͮ͝ڂǵ˱Ɏڂ̿ɟ̵ˍǵΰڂͮʎɟ ɟΞɟ˱ͮ͝ձڂǆɟڂɂ́ͽˍɎհڂʡ˱ڂͮʎɟ́̿ΰհڂͮʎ̿́΢ڂǵ΢ǵΰڂǵ˱Ɏڂ̿ɟȻͽʡˍɎڂɟΞɟ̿ΰͮʎʡ˱ʄհڂȻͽͮڂΰ́ͽ ɂǵ˱ڂʡ˪ǵʄʡ˱ɟڂʎ́΢ڂͮʎǵͮڂ΢́ͽˍɎڂͮǵ˅ɟڂˍ́ͮ͝ڂ́ɿڂͮʡ˪ɟձڂƉ́ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂͮ͝ǵ̿ͮʡ˱ʄڂɿ̿́˪ ͝ɂ̿ǵͮɂʎհڂ΢ɟ՟̿ɟڂ́˱ˍΰڂʄ́ʡ˱ʄڂͮ́ڂ̿ɟ̵ˍǵΰڂͮʎɟڂɟΞɟ˱ͮ͝ڂ̿ɟˍǵͮɟɎڂͮ́ڂɂǵ̿ͮ͝ձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԍԎ @ɟɿ́̿ɟڂ̿ɟ̵ˍǵΰʡ˱ʄհڂ΢ɟ՟ˍˍڂ˱ɟɟɎڂǵڂ΢ǵΰڂͮ́ڂ̿ɟ͝ɟͮڂ́ͽ̿ڂɂǵ̿ͮ͝ڂͮǵȻˍɟձڂŴ̿́ʽɟɂͮ́̿͝ ʎǵΞɟڂǵڂȻͽʡˍͮՈʡ˱ڂ́͝ˍͽͮʡ́˱ڂɿ́̿ڂͮʎʡ͝մڂͮʎɟڂ ڂ˪ɟͮʎ́Ɏմ Ɨʎʡ͝ڂ˪ɟͮʎ́Ɏڂʡ͝ڂ̿ͽ˱ڂ΢ʎɟ˱ɟΞɟ̿ڂ΢ɟڂ̿ɟ̵ˍǵΰڂͮʎɟڂ̵̿́ʽɟɂͮ́̿ձڂƗʎɟڂɿʡ˱ǵˍڂͮʎʡ˱ʄڂͮ́ڂɎ́ ǵɿͮɟ̿ڂɎɟ̵ˍ́ΰʡ˱ʄڂ́ͽ̿ڂɂʎǵ˱ʄɟ͝ڂʡ͝ڂͮ́ڂǵɂͮͽǵˍˍΰڂ̿ɟ̵ˍǵΰڂͮʎʡ͝ڂ̵̿́ʽɟɂͮ́̿ձڂƗʎʡ͝ڂʡ͝ Ɏ́˱ɟڂ΢ʡͮʎڂͮʎɟڂɿ́ˍˍ́΢ʡ˱ʄڂǵ̿ͮʡ͝ǵ˱ڂɂ́˪˪ǵ˱Ɏմ ɿͮɟ̿ڂͮʎʡ͝ڂɂ́˪˪ǵ˱Ɏڂʡ͝ڂɿʡ˱ʡ͝ʎɟɎհڂͮʎɟڂɟΞɟ˱ͮ͝ڂ΢ʡˍˍڂʎǵΞɟڂȻɟɟ˱ڂ̿ɟ̵ˍǵΰɟɎڂǵ˱Ɏ ͮʎɟڂɂǵ̿ͮڂ̵̿́ʽɟɂͮ́̿ڂ΢́ͽˍɎڂʎǵΞɟڂ΢̿ʡͮͮɟ˱ڂͮʎɟڂɂʎɟɂ˅ɟɎڂ́ͽͮڂɎǵͮɟڂͮ́ڂǵˍˍڂɂǵ̿ͮ͝հ ʡ˱ɂˍͽɎʡ˱ʄڂͮʎ́͝ɟڂʡ˱ڂͮʎɟڂ̵ǵͮ͝ձ Ɨʎ̿́΢ʡ˱ʄڂǵ΢ǵΰڂǵˍˍڂɂǵ̿ͮ͝ڂǵ˱Ɏڂ̿ɟȻͽʡˍɎʡ˱ʄڂͮʎɟ˪ڂɂǵ˱ڂȻɟɂ́˪ɟڂ̻ͽʡͮɟڂɟΫ̵ɟ˱͝ʡΞɟ ́Ξɟ̿ڂͮʡ˪ɟձڂÄ˪ǵʄʡ˱ɟڂǵڂ̵̿́Ɏͽɂͮʡ́˱ڂ͝ΰͮ͝ɟ˪ڂ΢ʡͮʎڂΰɟǵ̿͝ڂ́ɿڂɎǵͮǵնڂ̿ɟȻͽʡˍɎʡ˱ʄڂǵˍˍ ɂǵ̿ͮ͝ڂɂ́ͽˍɎڂͮǵ˅ɟڂʎ́ͽ̿͝հڂ˪ǵΰȻɟڂɟΞɟ˱ڂɎǵΰ͝ձڂǓ́ͽڂ΢́ͽˍɎ˱՟ͮڂ΢ǵ˱ͮڂΰ́ͽ̿ڂ͝ΰͮ͝ɟ˪ ͮ́ڂȻɟڂɎ́΢˱ڂʡ˱ڂգ˪ǵʡ˱ͮɟ˱ǵ˱ɂɟڂ˪́Ɏɟդڂǵˍˍڂͮʎǵͮڂͮʡ˪ɟձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԍԏ ǆɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɂ́Ξɟ̿ڂɎɟ̵ˍ́ΰ˪ɟ˱ͮڂͮ̿͝ǵͮɟʄʡɟ͝ڂɿ́̿ڂ͝ͽɂʎڂɂǵ͝ɟ͝ڂʡ˱ڂǵڂˍǵͮɟ̿ ɂʎǵ̵ͮɟ̿հڂȻͽͮڂʡͮ՟͝ڂǵˍ́͝ڂ΢́̿ͮʎڂ˪ɟ˱ͮʡ́˱ʡ˱ʄڂǵ˱́ͮʎɟ̿ڂ́͝ˍͽͮʡ́˱ձ Ä˱ͮ͝ɟǵɎڂ́ɿڂɂʎǵ˱ʄʡ˱ʄڂͮʎɟڂɂǵ̿ͮڂʡͮ͝ɟˍɿհڂ΢ɟڂɂ́ͽˍɎڂ˪ǵ˅ɟڂǵڂ˱ɟ΢ڂ̵̿́ʽɟɂͮʡ́˱հ ɎɟɎʡɂǵͮɟɎڂͮ́ڂͮʎɟڂ̿ɟ̵́̿ͮڂ́ͽ̿ڂɂˍʡɟ˱ͮڂʡ͝ڂǵ͝˅ʡ˱ʄձڂƗʎɟΰڂ΢ǵ˱ͮڂͮ́ڂ˅˱́΢ڂ΢ʎǵͮ ɂͽͮ́͝˪ɟ̿͝ڂɂʎɟɂ˅ɟɎڂ́ͽͮڂͮʎɟʡ̿ڂɂǵ̿ͮڂʡ˱ڂˍɟ͝͝ڂͮʎǵ˱ڂԆԅڂ˪ʡ˱ͽͮɟ͝հڂ́͝ڂˍɟͮ՟͝ڂ˪ǵ˅ɟڂǵ ɎɟɎʡɂǵͮɟɎڂͮǵȻˍɟڂͮʎǵͮڂ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟڂǵ˪́ͽ˱ͮڂ́ɿڂͮʡ˪ɟڂǵڂɂǵ̿ͮڂ΢ǵ͝ڂǵɂͮʡΞɟձ ɟ̿ɟ՟͝ڂͮʎɟڂ˪ʡʄ̿ǵͮʡ́˱մ ˱Ɏڂʎɟ̿ɟ՟͝ڂͮʎɟڂ̵̿́ʽɟɂͮʡ́˱մ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԍԐ ʡ˱ǵˍˍΰհڂ΢ɟ՟ˍˍڂʎǵΞɟڂͮ́ڂ˪ǵ˅ɟڂǵڂ̵̿́ʽɟɂͮ́̿ձڂǆɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂ˪ǵ˅ɟڂǵڂ˱ɟ΢ڂɂˍǵ͝͝հ Ȼͽͮڂ΢ɟ՟ˍˍڂˍʡͮ͝ɟ˱ڂͮ́ڂͮʎɟڂɟΫʡͮ͝ʡ˱ʄڂ ڂǵ˱Ɏڂ ɟΞɟ˱ͮ͝մ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ Ԏԅ ǆʎɟ˱ɟΞɟ̿ڂǵڂɂǵ̿ͮڂʡ͝ڂʡ˱ʡͮʡǵˍʡφɟɎհڂͮʎʡ͝ڂ̵̿́ʽɟɂͮ́̿ڂ΢ʡˍˍڂɂ̿ɟǵͮɟڂǵڂ˱ɟ΢ ڂ̵̿́ʽɟɂͮʡ́˱հڂǵ˱Ɏڂͮ́̿͝ɟڂͮʎɟڂɎǵͮɟڂͮʎɟڂɟΞɟ˱ͮڂ΢ǵ͝ڂͮ̿ʡʄʄɟ̿ɟɎձ ĩ́ͮɟڂͮʎǵͮڂ΢ɟ՟̿ɟڂ̿ɟ̵ͽ̵̿́͝ʡ˱ʄڂͮʎɟڂɂǵ̿ͮ՟͝ڂƣƣÄSڂǵ͝ڂͮʎɟڂɎͽ̿ǵͮʡ́˱՟͝ڂƣƣÄSձڂƉʡ˱ɂɟ ڂǵ˱Ɏڂ ڂǵ̿ɟڂǵڂ́˱ɟՈͮ́Ո́˱ɟڂ̿ɟˍǵͮʡ́˱հڂʡͮ՟͝ڂľČڂͮ́ڂ̿ɟͽ͝ɟڂʡͮձ Ɨɟɂʎ˱ʡɂǵˍˍΰڂΰ́ͽڂ΢́ͽˍɎ˱՟ͮڂɟΞɟ˱ڂ˱ɟɟɎڂǵڂɎɟɎʡɂǵͮɟɎڂƣƣÄSڂɿ́̿ڂͮʎʡ͝ڂ̵̿́ʽɟɂͮʡ́˱հ ȻͽͮڂĖǵ̿ǵΞɟˍڂɟΫ̵ɟɂͮ͝ڂʡͮڂͮ́ڂȻɟڂͮʎɟ̿ɟڂ˱ɟΞɟ̿ͮʎɟˍɟ͝͝ձ ĩɟΫͮհڂ΢ʎɟ˱ڂǵڂ ڂɟΞɟ˱ͮڂʡ͝ڂͮ̿ʡʄʄɟ̿ɟɎհڂ΢ɟڂͽ̵ɎǵͮɟڂͮʎɟڂɟΫʡͮ͝ʡ˱ʄ ڂɿ́̿ڂͮʎǵͮڂɂǵ̿ͮհڂǵ˱ɎڂɂǵˍɂͽˍǵͮɟڂͮʎɟڂɎͽ̿ǵͮʡ́˱ڂʡ˱ڂ˪ʡ˱ͽͮɟ͝ձڂǆʎɟ˱ ͮʎʡ͝ڂ̵̿́ʽɟɂͮ́̿ڂʡ͝ڂ̿ͽ˱ڂɿ́̿ڂ̵̿ɟΞʡ́ͽ͝ˍΰڂɎʡ̵͝ǵͮɂʎɟɎڂɟΞɟ˱ͮ͝հڂʡͮڂ΢ʡˍˍڂɂ̿ɟǵͮɟڂǵڂ˱ɟ΢ ڂɿ́̿ڂǵˍˍڂɟΫʡͮ͝ʡ˱ʄڂɂǵ̿ͮ͝ڂȻɟɂǵͽ͝ɟڂ́ɿڂͮʎɟڂ ɟΞɟ˱ͮհڂǵ͝ڂ΢ɟˍˍڂɂǵˍɂͽˍǵͮɟڂͮʎɟڂɎͽ̿ǵͮʡ́˱ڂ΢ʎɟ˱ڂͮʎ́͝ɟڂɂǵ̿ͮ͝ڂ΢ɟ̿ɟڂɿʡ˱ǵˍˍΰ ɂʎɟɂ˅ɟɎڂ́ͽͮձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԎԆ Ɨʎɟڂ́˱ˍΰڂͮʎʡ˱ʄڂˍɟɿͮڂͮ́ڂɎ́ڂʡ͝ڂɎɟ̵ˍ́ΰڂͮʎɟ͝ɟڂɂʎǵ˱ʄɟ͝հڂǵ˱Ɏڂ̿ɟ̵ˍǵΰڂͮʎɟڂɟΞɟ˱ͮ͝ ́˱ڂ́ͽ̿ڂ˱ɟ΢ˍΰڂɂ̿ɟǵͮɟɎڂ̵̿́ʽɟɂͮ́̿մ Ǔ́ͽڂɂǵ˱ڂ͝ɟɟڂʎ́΢ڂ΢ɟ՟Ξɟڂɂ̿ɟǵͮɟɎڂǵ˱́ͮʎɟ̿ڂʡ˱ͮɟ̵̿̿ɟͮǵͮʡ́˱ڂ́ɿڂͮʎɟڂ͝ǵ˪ɟڂɟΞɟ˱ͮ ͮ̿͝ɟǵ˪ڂȻΰڂɂ̿ɟǵͮʡ˱ʄڂǵڂ˱ɟ΢ڂ̵̿́ʽɟɂͮ́̿ڂͮʎǵͮڂˍʡͮ͝ɟ˱͝ڂͮ́ڂͮʎɟڂ͝ǵ˪ɟڂɟΞɟ˱ͮ͝ձڂÄͮ՟͝ ́˱ɂɟڂǵʄǵʡ˱ڂǵ˱ڂʡˍˍͽͮ̿͝ǵͮʡ́˱ڂ́ɿڂʎ́΢ڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎհڂǵ˱Ɏ ̵̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟڂ́˱ˍΰڂǵڂ͝ʡɎɟڂɟɿɿɟɂͮձ @ɟ͝ʡɎɟ͝ڂȻɟʡ˱ʄڂǵȻˍɟڂͮ́ڂǵɂͮڂͽ̵́˱ڂͮʎʡ˱ʄ͝ڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂͮʎɟڂ̵ǵͮ͝հڂͮʎɟ̿ɟ՟͝ ǵ˱́ͮʎɟ̿ڂȻɟ˱ɟɿʡͮڂ΢ɟ՟Ξɟڂʄǵʡ˱ɟɎմڂ́˱ɂɟڂ́ͽ̿ڂ ڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟ ʄɟ˱ɟ̿ǵͮɟɎհڂʡͮ՟͝ڂΞɟ̿ΰڂɟǵ͝ΰڂͮ́ڂ̿ɟǵɎڂɿ̿́˪ڂͮʎɟ˪ձڂǆɟڂɎ́˱՟ͮڂʎǵΞɟڂͮ́ڂɎ́ڂǵ˱ΰڂʡ˱Ո ˪ɟ˪́̿ΰڂɂǵˍɂͽˍǵͮʡ́˱͝ڂ́̿ڂɎǵͮǵȻǵ͝ɟڂʽ́ʡ˱͝մڂͮʎɟڂɎǵͮǵڂʡ͝ڂ̿ʡʄʎͮڂͮʎɟ̿ɟհڂ΢ʎɟ˱ɟΞɟ̿ ΢ɟڂ˱ɟɟɎڂʡͮհڂʡ˱ڂͮʎɟڂ̿ʡʄʎͮڂɿ́̿˪ǵͮձڂƗʎʡ͝ڂǵˍ́͝ڂ˪ɟǵ˱͝ڂͮʎǵͮڂΰ́ͽڂɂ́ͽˍɎڂ˪ǵ˅ɟ ɎɟɎʡɂǵͮɟɎڂ̵̿́ʽɟɂͮʡ́˱͝ڂɿ́̿ڂ̵͝ɟɂʡɿʡɂڂ̵ǵʄɟ͝հڂɟΞɟ˱ڂ΢ʎɟ˱ڂͮʎ́͝ɟڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟ Ȼǵ͝ɟɎڂ́˱ڂͮʎɟڂ͝ǵ˪ɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ձڂĩ́ڂ˱ɟɟɎڂͮ́ڂɎΰ˱ǵ˪ʡɂǵˍˍΰڂȻͽʡˍɎڂǵ˱ڂǵɎ˪ʡ˱ Ɏǵ͝ʎȻ́ǵ̿ɎڂȻǵ͝ɟɎڂ́˱ڂͮʎɟڂ̵̿́ʽɟɂͮɟɎڂɂǵ̿ͮ͝ձڂĖɟͮ՟͝ڂʽͽͮ͝ڂ˪ǵ˅ɟڂǵڂɎɟɎʡɂǵͮɟɎ ̵̿́ʽɟɂͮʡ́˱ڂɿ́̿ڂͮʎǵͮڂɎǵ͝ʎȻ́ǵ̿Ɏձ ʡ˱ǵˍˍΰհڂͮʎɟ̿ɟ՟͝ڂ˱́ڂ˪́̿ɟڂɿɟǵ̿ڂ́ɿڂ˪ʡ͝͝ʡ˱ʄڂ́ͽͮմڂΰ́ͽڂɂǵ˱ڂǵɎɎڂʎ́΢ɟΞɟ̿ڂ˪ǵ˱ΰ ̵̿́ʽɟɂͮʡ́˱͝ڂΰ́ͽڂ΢ǵ˱ͮڂǵɿͮɟ̿ڂΰ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʎǵ͝ڂʄ́˱ɟڂʡ˱ͮ́ڂ̵̿́Ɏͽɂͮʡ́˱ձڂ͝ ˍ́˱ʄڂǵ͝ڂͮʎɟڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮ́̿͝ɟɎհڂΰ́ͽ՟̿ɟڂɿ̿ɟɟڂͮ́ڂ̿ɟ̵ˍǵΰڂͮʎɟ˪ڂǵ͝ڂ˪ǵ˱ΰڂͮʡ˪ɟ͝ ǵ˱Ɏڂʡ˱ڂ΢ʎǵͮɟΞɟ̿ڂ΢ǵΰڂΰ́ͽ՟Ɏڂˍʡ˅ɟձڂǆɟ՟ˍˍڂɂ́Ξɟ̿ڂͮʎɟڂ̵́΢ɟ̿ڂ́ɿڂ̵̿́ʽɟɂͮʡ́˱͝ڂɟΞɟ˱ ɿͽ̿ͮʎɟ̿ڂ΢ʎɟ˱ڂ΢ɟڂɎʡ͝ɂͽ͝͝ڂHŻżƉհڂǵڂ̵ͮ́ʡɂڂɿ́̿ڂǵڂˍǵͮɟ̿ڂɂʎǵ̵ͮɟ̿ձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ Ԏԇ Ŵ̿́ʽɟɂͮ́̿͝ڂͽ͝ͽǵˍˍΰڂɎ́˱՟ͮڂɎ́ڂ˪ͽɂʎڂ˪́̿ɟڂͮʎǵ˱ڂ˪́Ξʡ˱ʄڂɎǵͮǵڂɿ̿́˪ڂɟΞɟ˱ͮ͝ڂͮ́ ̵̿́ʽɟɂͮʡ́˱͝ձڂڂɂˍǵ͝͝ʡɂڂ̵̿́ʽɟɂͮʡ́˱ڂͮɟͮ͝ڂ΢́ͽˍɎڂɂ́˱͝ʡͮ͝ڂ́ɿڂ˪ǵ˱ͽǵˍˍΰڂ͝ɟ˱Ɏʡ˱ʄ ǵ˱ڂɟΞɟ˱ͮڂͮ́ڂǵڂ̵̿́ʽɟɂͮ́̿հڂǵ˱Ɏڂǵ͝͝ɟ̿ͮʡ˱ʄڂ΢ʎɟͮʎɟ̿ڂͮʎɟڂ̿ʡʄʎͮڂ̵̿́ʽɟɂͮʡ́˱ڂ΢ǵ͝ ˪ǵɎɟձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ Ԏԉ HǵΞɟǵͮ͝ @ɟɿ́̿ɟڂɟ˱Ɏʡ˱ʄڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿հڂÄڂ˱ɟɟɎڂͮ́ڂ˪ɟ˱ͮʡ́˱ڂǵڂɿɟ΢ڂɂǵΞɟǵͮ͝ձ Ä˱ڂɂǵ͝ɟڂ́ɿڂͮʎɟڂɂǵ̿ͮڂɎͽ̿ǵͮʡ́˱ڂɂǵˍɂͽˍǵͮʡ́˱հڂͮʎɟ̿ɟ՟͝ڂǵڂȻʡͮڂ˪́̿ɟڂͮ́ڂͮɟͮ͝մ ǆʎǵͮڂ΢ɟڂʎǵΞɟ˱՟ͮڂͮɟͮ͝ɟɎڂΰɟͮڂʡ͝ڂ΢ʎɟͮʎɟ̿ڂͮʎɟ͝ɟڂ̵̿́ʽɟɂͮ́̿͝ڂǵɂͮͽǵˍˍΰڂˍʡͮ͝ɟ˱ڂͮ́ ͮʎɟڂ̿ʡʄʎͮڂɟΞɟ˱ͮ͝ձڂƗʎǵͮ՟͝ڂ́͝˪ɟͮʎʡ˱ʄڂ΢ɟ՟ˍˍڂɂ́˪ɟڂȻǵɂ˅ڂͮ́ڂˍǵͮɟ̿ڂ΢ʎɟ˱ڂ΢ɟ՟̿ɟ ΢̿ʡͮʡ˱ʄڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝͝ձ


ԍձڂŴ̿́ʽɟɂͮ́̿͝ڂʡ˱ڂSɟ̵ͮʎ ԎԊ Ɨʎɟڂɿʡ̿ͮ͝ڂ́˱ɟڂÄڂ˪ɟ˱ͮʡ́˱ɟɎڂǵˍ̿ɟǵɎΰմڂ̿ɟ̵ˍǵΰʡ˱ʄڂɟΞɟ˱ͮ͝ڂɂǵ˱ڂȻɟڂͮʡ˪ɟՈ ɂ́˱͝ͽ˪ʡ˱ʄձڂƗʎɟ̿ɟڂǵ̿ɟڂɂǵ͝ɟ͝ڂ΢ʎɟ̿ɟڂͮʎʡ͝ڂʡ͝˱՟ͮڂǵڂ̵̿́Ȼˍɟ˪հڂȻͽͮڂ́͝˪ɟͮʡ˪ɟ͝ ΰ́ͽڂ˱ɟɟɎڂͮ́ڂȻɟڂǵ΢ǵ̿ɟڂͮʎǵͮڂΰ́ͽ̿ڂɎɟ̵ˍ́ΰ˪ɟ˱ͮڂͮ̿͝ǵͮɟʄΰڂ˪ʡʄʎͮڂȻɟɂ́˪ɟڂ˪́̿ɟ ɂ́˪̵ˍɟΫձ ĩɟΫͮհڂͮʎɟ̿ɟ՟͝ڂǵˍ́͝ڂͮʎɟڂ˪ǵͮͮɟ̿ڂ́ɿڂ΢ʎʡɂʎڂɎǵͮǵڂͮ́ڂͮ́̿͝ɟڂʡ˱ڂɟΞɟ˱ͮ͝ձڂǆʎʡˍɟ ˪ǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ̵̿́ʽɟɂͮʡ́˱͝ڂʡ͝ڂɟǵ͝ΰհڂ˪ǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂɟΞɟ˱ͮ͝ڂԲˍʡ˅ɟ ǵɎɎʡ˱ʄڂǵڂ̵̵̿́ɟ̿ͮΰڂ́̿ڂ̿ɟ˪́Ξʡ˱ʄڂ́˱ɟԳڂʡ͝ڂΞɟ̿ΰڂɎʡɿɿʡɂͽˍͮձڂHʎǵ˱ʄʡ˱ʄڂǵ˱ڂɟΞɟ˱ͮ ˪ʡʄʎͮڂʎǵΞɟڂȻʡʄڂɂ́˱͝ɟ̻ͽɟ˱ɂɟ͝ڂ΢ʎɟ˱ڂ̿ɟ̵ˍǵΰʡ˱ʄڂͮʎɟ˪ձڂƗʎʡ͝ڂʡ͝ڂǵˍ́͝ڂǵڂ̵ͮ́ʡɂ ΢ɟ՟ˍˍڂ̵͝ɟ˱Ɏڂǵڂɂʎǵ̵ͮɟ̿ڂ́˱ڂˍǵͮɟ̿ڂʡ˱ڂͮʎʡ͝ڂȻ́́˅ձ Sɟ̵͝ʡͮɟڂͮʎɟ͝ɟڂɂǵΞɟǵͮ͝հڂÄڂͮʎʡ˱˅ڂͮʎɟ̿ɟ՟͝ڂˍ́ͮ͝ڂ́ɿڂΞǵˍͽɟڂʡ˱ڂͽ͝ʡ˱ʄڂǵ˱ڂɟΞɟ˱ͮՈ ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪ձڂǆʎʡˍɟڂ́͝˪ɟڂ̵̿́Ȼˍɟ˪͝ڂǵ̿ɟڂʎǵ̿Ɏɟ̿ڂͮ́ڂ́͝ˍΞɟڂȻɟɂǵͽ͝ɟڂ́ɿ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂ́ͮʎɟ̿͝ڂȻɟɂ́˪ɟڂͮ̿ʡΞʡǵˍձڂǆɟ՟ˍˍڂɎɟɎʡɂǵͮɟڂͮʎɟڂɿͽͮͽ̿ɟڂɂʎǵ̵ͮɟ̿͝ ͮ́ڂɿͽ̿ͮʎɟ̿ڂɟΫ̵ˍ́̿ʡ˱ʄڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮ՟͝ڂͮ́ڂȻɟڂʄǵʡ˱ɟɎڂɿ̿́˪ڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄձڂ^Ξɟ˱ڂ˪́̿ɟڂʡ͝ڂ̵́͝͝ʡȻˍɟհڂͮʎǵ˱˅͝ڂͮ́ڂͮʎɟڂ͝ʡ˪̵ˍɟڂɂ́˱ɂɟ̵ͮڂ́ɿڂͮ́̿͝ʡ˱ʄ ɟΞɟ˱ͮ͝ձ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ Ԏԋ ǆʎʡˍɟڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟڂǵڂ̵́΢ɟ̿ɿͽˍڂͮ́́ˍհڂͮʎɟΰڂǵˍ́͝ڂʎǵΞɟڂͮʎɟʡ̿ڂ͝ʎ́̿ͮɂ́˪ʡ˱ʄ͝ձ Ä˪ǵʄʡ˱ɟڂΰ́ͽ̿ڂɂˍʡɟ˱ͮڂǵ͝˅ʡ˱ʄڂɿ́̿ڂɎʡɿɿɟ̿ɟ˱ͮڂ˅ʡ˱Ɏ͝ڂ́ɿڂ̿ɟ̵́̿ͮ͝ձڂÄ˱ڂͮʎǵͮڂɂǵ͝ɟհ ͮʎɟ̿ɟڂ˪ʡʄʎͮڂȻɟڂ́͝˪ɟڂ́Ξɟ̿ʎɟǵɎڂͮ́ڂ˪ǵ˅ʡ˱ʄڂǵڂɎɟɎʡɂǵͮɟɎڂ̵̿́ʽɟɂͮʡ́˱ڂɿ́̿ڂɟΞɟ̿ΰ ͝ʡ˱ʄˍɟڂ̿ɟ̵́̿ͮձڂÄɿڂ̿ɟ̵́̿ͮ͝ڂ˱ɟɟɎڂͮ́ڂȻɟڂɿʡˍͮɟ̿ǵȻˍɟڂ́˱ڂ̵ͮ́ڂ́ɿڂͮʎǵͮհڂΰ́ͽڂ˪ʡʄʎͮڂɟ˱Ɏ ͽ̵ڂ΢ʡͮʎڂˍ́ͮ͝ڂ́ɿڂʡͮɟ̿ǵͮʡ́˱͝ڂ́ɿڂͮʎɟڂ͝ǵ˪ɟڂ̵̿́ʽɟɂͮʡ́˱ձ Ɨǵ˅ɟڂͮʎʡ͝ڂɟΫǵ˪̵ˍɟմڂΰ́ͽ̿ڂɂˍʡɟ˱ͮڂ΢ǵ˱ͮ͝ڂǵڂ̿ɟ̵́̿ͮڂͮʎǵͮڂ͝ʎ́΢͝ڂɟǵ̿˱ʡ˱ʄ͝ڂɿ́̿ ̵̿́Ɏͽɂͮ͝ڂɿ́̿ڂǵڂʄʡΞɟ˱ڂ̵ɟ̿ʡ́ɎձڂÄ˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝մڂȻ́ͮʎڂ ڂǵ˱Ɏڂ ڂǵ̿ɟ ͮ΢́ڂΞǵ̿ʡǵȻˍɟ͝ձڂÄͮڂ΢́ͽˍɎڂȻɟڂʡ˪̵́͝͝ʡȻˍɟڂͮ́ڂʄɟ˱ɟ̿ǵͮɟڂǵڂ̿́΢ڂɿ́̿ڂɟΞɟ̿ΰڂ̵́͝͝ʡȻˍɟ ̵ɟ̿ʡ́Ɏڂǵ˱Ɏڂ̵̿́Ɏͽɂͮڂɂ́˪Ȼʡ˱ǵͮʡ́˱ձ ľ˱ɟڂ΢ǵΰڂ́ɿڂ́͝ˍΞʡ˱ʄڂ͝ͽɂʎڂǵڂ̵̿́Ȼˍɟ˪ڂ΢ʡͮʎڂ̵̿́ʽɟɂͮʡ́˱͝ڂʡ͝ڂͮ́ڂʎǵΞɟڂǵ ˱́̿˪ǵˍʡφɟɎڂɎǵͮǵڂ͝ɟͮհڂǵ˱Ɏڂʄ̿́ͽ̵ڂͮʎɟ˪ڂͮ́ʄɟͮʎɟ̿ڂ́˱ڂͮʎɟڂɿˍΰձڂǓ́ͽڂɂ́ͽˍɎڂ˅ɟɟ̵ ǵڂ̵̿́ʽɟɂͮʡ́˱ڂͮʎǵͮڂˍʡͮ͝͝ڂɟǵ̿˱ʡ˱ʄ͝ڂ̵ɟ̿ڂ̵̿́Ɏͽɂͮڂ̵ɟ̿ڂɎǵΰڂǵ˱Ɏڂɿʡˍͮɟ̿ڂǵ˱Ɏ ǵʄʄ̿ɟʄǵͮɟڂͮʎǵͮڂɎǵͮǵڂȻǵ͝ɟɎڂ́˱ڂͮʎɟڂͽ͝ɟ̿՟͝ڂ̿ɟ̻ͽɟͮ͝ձ Ɨʎǵͮڂʡ͝ڂǵڂΞǵˍʡɎڂǵ̵̵̿́ǵɂʎڂͮ́ڂͮʎɟڂ̵̿́Ȼˍɟ˪հڂͮʎ́ͽʄʎڂͮʎɟ̿ɟ՟͝ڂǵ˱ڂɟǵ͝ʡɟ̿ڂ́͝ˍͽͮʡ́˱ ͮʎǵͮڂ͝˅ʡ̵͝ڂͮʎɟڂ˱ɟɟɎڂɿ́̿ڂͽ͝ʡ˱ʄڂǵ˱ڂʡ˱ͮɟ̿˪ɟɎʡǵͮɟڂ̵̿́ʽɟɂͮʡ́˱ڂͮǵȻˍɟմڂɟΞɟ˱ͮ ̻ͽɟ̿ʡɟ͝ձ ˱ڂɟΞɟ˱ͮڂ̻ͽɟ̿ΰڂʡ͝ڂǵڂɂˍǵ͝͝ڂͮʎǵͮڂʄǵͮʎɟ̿͝ڂǵڂȻͽ˱ɂʎڂ́ɿڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ̿ɟ̵ˍǵΰ͝ ͮʎɟ˪ڂ́˱ڂͮʎɟڂɿˍΰձڂƗʎɟڂɎʡɿɿɟ̿ɟ˱ɂɟڂ΢ʡͮʎڂ̿ɟ̵ˍǵΰʡ˱ʄڂ̵̿́ʽɟɂͮʡ́˱͝ڂʡ͝ڂͮʎǵͮڂǵ˱ڂɟΞɟ˱ͮ ̻ͽɟ̿ΰڂ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂգǵ̵̵ˍʡɂǵͮʡ́˱ڂͮ͝ǵͮɟդڂɟΫɂˍͽ͝ʡΞɟˍΰڂʡ˱Ո˪ɟ˪́̿ΰմڂʡͮڂ΢́˱՟ͮ ͮ́̿͝ɟڂǵ˱ΰͮʎʡ˱ʄڂʡ˱ڂǵڂɎǵͮǵȻǵ͝ɟձڂ^Ξɟ̿ΰڂͮʡ˪ɟڂΰ́ͽڂ̵ɟ̿ɿ́̿˪ڂǵ˱ڂɟΞɟ˱ͮڂ̻ͽɟ̿ΰհڂʡͮ ΢ʡˍˍڂ̿ɟȻͽʡˍɎڂʡͮ͝ڂʡ˱ͮɟ̿˱ǵˍڂͮ͝ǵͮɟڂǵʄǵʡ˱ձڂƗʎʡ͝ڂ̵̿ʡ˱ɂʡ̵ˍɟڂǵˍˍ́΢͝ڂΰ́ͽڂͮ́ڂȻͽʡˍɎڂǵ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ Ԏԍ ʎʡʄʎˍΰڂɂͽͮ́͝˪ʡφǵȻˍɟڂ̻ͽɟ̿ΰڂͮʎǵͮڂɂǵ˱ڂɟΫ̵́͝ɟڂ̿ɟ͝ͽˍͮ͝ڂȻǵ͝ɟɎڂ́˱ڂͮʎɟڂͽ͝ɟ̿՟͝ ˱ɟɟɎ͝ձ Ėɟͮ՟͝ڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂ́ͽ̿ڂɟΞɟ˱ͮڂ̻ͽɟ̿ΰڂɂˍǵ͝͝մ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ ԎԎ ǆʎɟ˱ɟΞɟ̿ڂ΢ɟڂɂ̿ɟǵͮɟڂǵڂ˱ɟ΢ڂɟΞɟ˱ͮڂ̻ͽɟ̿ΰհڂ΢ɟ՟ˍˍڂ΢ǵ˱ͮڂͮ́ڂˍ́ǵɎڂͮʎɟڂ̿ɟˍǵͮɟɎ ɟΞɟ˱ͮ͝ڂʡ˱ͮ́ڂ˪ɟ˪́̿ΰձڂǆɟ՟Ξɟڂǵˍ̿ɟǵɎΰڂ͝ɟɟ˱ڂͮʎǵͮڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮ́̿͝ɟɎڂʡ˱ڂͮʎɟ ڂ˪́Ɏɟˍհڂǵ˱Ɏڂͮʎǵͮڂ΢ɟڂɂǵ˱ڂͽ͝ɟڂʡͮڂͮ́ڂ̻ͽɟ̿ΰڂ́ͽ̿ڂͮ́̿͝ɟɎ ɟΞɟ˱ͮ͝մ Ɖʡ˱ɂɟڂͮʎɟ̿ɟڂǵ̿ɟڂ̵́ͮɟ˱ͮʡǵˍˍΰڂ˪ʡˍˍʡ́˱͝ڂ́ɿڂɟΞɟ˱ͮ͝ڂͮ́̿͝ɟɎڂʡ˱ڂ́ͽ̿ڂɎǵͮǵȻǵ͝ɟհڂʡͮ՟͝ Ȼɟͮ͝ڂͮ́ڂ˅ɟɟ̵ڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟڂʡ˱ڂ˪ʡ˱Ɏմ ΢ɟڂɿʡˍͮɟ̿ڂɟΞɟ˱ͮ͝ڂȻǵ͝ɟɎڂ́˱ڂͮʎɟʡ̿ڂͮΰ̵ɟڂՈڂ΢ɟ՟̿ɟڂ́˱ˍΰڂʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ ڂɟΞɟ˱ͮ͝նڂ˱ɟΫͮ ΢ɟڂɿʡˍͮɟ̿ڂ́˱ڂͮʎɟڂ̵ɟ̿ʡ́Ɏڂͮ́ڂɿͽ̿ͮʎɟ̿ڂ˱ǵ̿̿́΢ڂ́ͽ̿ڂ̻ͽɟ̿ΰնڂǵ˱Ɏڂɿʡ˱ǵˍˍΰ ΢ɟڂͽ͝ɟڂǵڂɂͽ̿́̿͝ڂͮ́ڂˍ́ǵɎڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂʡ˱ɂ̿ɟ˪ɟ˱ͮǵˍˍΰڂʡ˱ͮ͝ɟǵɎڂ́ɿڂˍ́ǵɎʡ˱ʄ ǵˍˍڂ́ɿڂͮʎɟ˪ڂʡ˱ͮ́ڂ˪ɟ˪́̿ΰڂǵͮڂ́˱ɂɟձ Վ Վ Վ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ Ԏԏ ǆʡͮʎڂǵˍˍڂ̿ɟˍɟΞǵ˱ͮڂɟΞɟ˱ͮ͝ڂǵΞǵʡˍǵȻˍɟհڂ΢ɟڂˍ̵́́ڂ́Ξɟ̿ڂͮʎɟ˪ڂǵ˱Ɏڂǵ̵̵ˍΰڂͮʎɟ˪ ͽ͝ʡ˱ʄڂ ձڂƣ˱Ɏɟ̿ڂͮʎɟڂʎ́́Ɏհڂͮʎʡ͝ڂ˪ɟͮʎ́Ɏڂˍ́́˅͝ڂɿ́̿ڂɟΞɟ˱ͮ ˍʡͮ͝ɟ˱ɟ̿͝ڂ́˱ڂͮʎɟڂ̻ͽɟ̿ΰڂɂˍǵ͝͝ڂʡͮ͝ɟˍɿհڂǵ˱Ɏڂɂǵˍˍ͝ڂͮʎ́͝ɟڂˍʡͮ͝ɟ˱ɟ̿͝ڂǵ͝ڂʡɿڂͮʎɟڂɟΞɟ˱ͮ ΢ǵ͝ڂɎʡ̵͝ǵͮɂʎɟɎڂʽͽͮ͝ڂ˱́΢նڂ˪ͽɂʎڂˍʡ˅ɟڂ̿ɟ̵ˍǵΰʡ˱ʄڂɟΞɟ˱ͮ͝ڂɿ́̿ڂǵڂ̵̿́ʽɟɂͮ́̿ձڂƉͽɂʎ ǵڂˍʡͮ͝ɟ˱ɟ̿ڂʡ͝ڂǵڂ̵̿́ͮɟɂͮɟɎڂ˪ɟͮʎ́Ɏڂ́˱ڂͮʎɟڂɟΞɟ˱ͮڂɂˍǵ͝͝ڂʡͮ͝ɟˍɿհڂǵ˱Ɏڂˍ́́˅͝ڂˍʡ˅ɟ ͮʎʡ͝մ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ ԎԐ Ėɟͮ՟͝ڂʄ́ڂͮʎ̿́ͽʄʎڂͮʎʡ͝ڂͮ͝ɟ̵ڂȻΰڂͮ͝ɟ̵ձڂƗʎɟڂɿʡ̿ͮ͝ڂͮʎʡ˱ʄڂΰ́ͽڂ͝ʎ́ͽˍɎڂ˱́ͮɟڂʡ͝ڂͮʎǵͮ ΢ʎɟ˱ɟΞɟ̿ڂǵڂɂǵ̿ͮڂʡ͝ڂɂʎɟɂ˅ɟɎڂ́ͽͮհڂǵ˱ڂ́̿Ɏɟ̿ڂʡ͝ڂɂ̿ɟǵͮɟɎձڂƗʎǵͮ՟͝ڂ΢ʎΰڂ΢ɟڂˍʡͮ͝ɟ˱ ͮ́ڂͮʎɟڂ ڂɟΞɟ˱ͮմڂʡͮ՟͝ڂͮʎɟڂ̵̿́́ɿڂͮʎɟڂ͝ǵˍɟڂǵɂͮͽǵˍˍΰڂʎǵ̵̵ɟ˱ɟɎձ ÄɿڂɟΞɟ˱ͮ͝ڂͮɟ˱Ɏڂͮ́ڂʄ̿́΢ڂˍǵ̿ʄɟڂʡ˱ڂɎǵͮǵհڂʡͮڂ˪ʡʄʎͮڂȻɟڂǵڂʄ́́ɎڂʡɎɟǵڂͮ́ڂͽ͝ɟڂɎǵͮǵ ͮ̿ǵ˱͝ɿɟ̿ڂ́Ȼʽɟɂͮ͝ڂʡ˱ڂͮʎɟ˪ձڂƗʎǵͮ՟͝ڂɟΫǵɂͮˍΰڂ΢ʎǵͮڂʎǵ̵̵ɟ˱͝ڂ΢ʡͮʎڂͮʎ́͝ɟ ڂǵ˱Ɏڂ ڂ́Ȼʽɟɂͮ͝ձڂƗʎɟΰڂǵ̿ɟڂ͝ʡ˪̵ˍɟڂ́Ȼʽɟɂͮ͝ ɂ́˱ͮǵʡ˱ʡ˱ʄڂɎǵͮǵڂͮʎǵͮڂɂǵ˱ڂȻɟڂ͝ɟ̿ʡǵˍʡφɟɎձ ĩɟΫͮհڂ΢ɟڂɿʡˍͮɟ̿ڂ́ͽ̿ڂɂ́ˍˍɟɂͮʡ́˱ڂ́ɿڂ́̿Ɏɟ̿ڂˍʡ˱ɟ͝ڂȻΰڂͮʎɟڂ̵̿́Ɏͽɂͮ͝ڂʡ˱ڂͮʎɟ˪ձڂǆɟ՟̿ɟ ́˱ˍΰڂʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ڂ̵̿́Ɏͽɂͮ͝ڂͮʎǵͮڂ˪ǵͮɂʎڂ́ͽ̿ڂ̵̿ɟɎɟɿʡ˱ɟɎڂɿʡˍͮɟ̿ձ ʡ˱ǵˍˍΰհڂ΢ɟڂǵɎɎڂǵˍˍڂͮʎɟڂɟǵ̿˱ʡ˱ʄ͝ڂɿ̿́˪ڂʡ˱ɎʡΞʡɎͽǵˍڂ́̿Ɏɟ̿ڂˍʡ˱ɟ͝ڂͮ́ʄɟͮʎɟ̿հڂǵ˱Ɏ ʡ˱ɂ̿ɟǵ͝ɟڂ́ͽ̿ڂʡ˱ͮɟ̿˱ǵˍڂ ڂΞǵˍͽɟձڂżɟ˪ɟ˪Ȼɟ̿ڂͮʎǵͮڂ΢ɟ՟̿ɟڂǵ̵̵ˍΰʡ˱ʄ ɟΞɟ˱ͮڂǵɿͮɟ̿ڂɟΞɟ˱ͮհڂ́͝ڂ΢ɟڂ˱ɟɟɎڂͮ́ڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟڂʄ̿ǵ˱Ɏڂͮ́ͮǵˍڂͽ͝ʡ˱ʄڂǵ˱ ʡ˱ͮ͝ǵ˱ɂɟڂΞǵ̿ʡǵȻˍɟձ ɿͮɟ̿ڂǵˍˍڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂǵ̵̵ˍʡɟɎհڂͮʎɟڂ́˱ˍΰڂͮʎʡ˱ʄڂˍɟɿͮڂͮ́ڂɎ́ڂʡ͝ڂɟΫ̵́͝ɟڂͮʎɟڂʡ˱ͮɟ̿˱ǵˍ ڂͮ́ڂͮʎɟڂ́ͽͮ͝ʡɎɟڂ΢́̿ˍɎմ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ ԏԅ ǆʡͮʎڂǵˍˍڂ́ɿڂͮʎʡ͝ڂʡ˱ڂ̵ˍǵɂɟհڂ΢ɟ՟̿ɟڂ˱́΢ڂǵȻˍɟڂͮ́ڂʄɟ˱ɟ̿ǵͮɟڂͮʎɟ͝ɟڂ̿ɟ̵́̿ͮ͝ڂ́˱ڂͮʎɟ ɿˍΰհڂʡ˱ڂ˪ɟ˪́̿ΰմ Ä˱ڂǵڂ΢ǵΰհڂΰ́ͽڂɂǵ˱ڂͮʎʡ˱˅ڂ́ɿڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝ڂǵ͝ڂ̵̿́ʽɟɂͮ́̿͝ڂǵ˱Ɏڂ̵̿́ʽɟɂͮʡ́˱͝ ɂ́˪Ȼʡ˱ɟɎմڂʡ˱ͮ͝ɟǵɎڂ́ɿڂ˪ǵ˱ͽǵˍˍΰڂ̿ɟ̵ˍǵΰʡ˱ʄڂɟΞɟ˱ͮ͝ڂʡ˱ͮ́ڂǵڂɎǵͮǵȻǵ͝ɟհڂ΢ɟ՟̿ɟ ̿ɟ̵ˍǵΰʡ˱ʄڂͮʎɟ˪ڂ́˱ڂͮʎɟڂɿˍΰڂʡ˱ڂ˪ɟ˪́̿ΰձ ^Ξɟ˱ͮڂ̻ͽɟ̿ʡɟ͝ڂǵ̿ɟ˱՟ͮڂͮʎɟڂ́͝ˍͽͮʡ́˱ڂͮ́ڂǵˍˍڂ̵̿́Ȼˍɟ˪͝հڂȻͽͮڂͮʎɟΰڂǵ̿ɟڂ̻ͽʡͮɟڂͽ͝ɟɿͽˍ ͮ́ڂ́͝ˍΞɟڂ̵͝ɟɂʡɿʡɂڂ̻ͽɟͮ͝ʡ́˱͝ڂͮʎǵͮڂ́˱ˍΰڂ˱ɟɟɎڂǵڂ̿ɟˍǵͮʡΞɟˍΰڂ͝˪ǵˍˍڂǵ˪́ͽ˱ͮڂ́ɿ ɟΞɟ˱ͮ͝ڂǵ˱Ɏڂˍ́ͮ͝ڂ́ɿڂɿˍɟΫʡȻʡˍʡͮΰձڂˍ́͝ڂ˱́ͮɟڂͮʎǵͮڂΰ́ͽ՟̿ɟڂɿ̿ɟɟڂͮ́ڂˍʡͮ͝ɟ˱ڂͮ́ڂ˪ͽˍͮʡ̵ˍɟ ɟΞɟ˱ͮ͝ڂ΢ʡͮʎʡ˱ڂͮʎɟڂ͝ǵ˪ɟڂɟΞɟ˱ͮڂ̻ͽɟ̿ΰհڂǵ˱Ɏڂͮʎǵͮڂΰ́ͽڂɂǵ˱ڂɟΫ̵́͝ɟڂ΢ʎǵͮɟΞɟ̿ ͮ͝ǵͮɟڂΰ́ͽ՟Ɏڂˍʡ˅ɟձ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ ԏԆ ^Ξɟ˱ͮڂ̻ͽɟ̿ʡɟ͝ڂǵ̿ɟڂʡ́͝ˍǵͮɟɎڂɂ́˪̵́˱ɟ˱ͮ͝հڂ˪ǵ˅ʡ˱ʄڂͮʎɟ˪ڂɟǵ͝ΰڂͮ́ڂͮɟͮ͝ձڂˍˍڂ΢ɟ ˱ɟɟɎڂͮ́ڂɎ́ڂʡ͝ڂ͝ɟɟɎڂ́͝˪ɟڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂǵ͝͝ɟ̿ͮڂͮʎǵͮڂͮʎɟڂɂ́̿̿ɟɂͮڂ̿ɟ͝ͽˍͮڂʡ͝ ɂǵˍɂͽˍǵͮɟɎմ


Ԏձڂ^Ξɟ˱ͮڂŻͽɟ̿ʡɟ͝ ԏԇ ǆɟ՟ˍˍڂȻͽʡˍɎڂͽ̵́˱ڂͮʎɟڂʡɎɟǵڂ́ɿڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝ڂɟΞɟ˱ڂɿͽ̿ͮʎɟ̿ڂʡ˱ڂǵڂɿͽͮͽ̿ɟڂɂʎǵ̵ͮɟ̿հ Ȼͽͮڂɿʡ̿ͮ͝ڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂˍ́́˅ڂǵͮڂǵڂɂ̿ͽɂʡǵˍڂ˪ʡ͝͝ʡ˱ʄڂ̵ʡɟɂɟڂʡ˱ڂ́̿Ɏɟ̿ڂͮ́ڂ˪ǵ˱ǵʄɟ ɟΞɟ˱ͮڂɿˍ́΢ձ


ԏձڂżɟǵɂͮ́̿͝ ԏԉ ǆʡͮʎڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝հڂ̵̿́ʽɟɂͮ́̿͝ڂǵ˱ɎڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝հڂ΢ɟڂǵˍ̿ɟǵɎΰڂʎǵΞɟڂǵڂȻǵ͝ʡɂ ͮ́́ˍ͝ɟͮڂͮ́ڂɎɟ͝ʡʄ˱ڂǵ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪ձڂƗʎɟ̿ɟ՟͝ڂͮ͝ʡˍˍڂ́͝˪ɟͮʎʡ˱ʄ ʡ˪̵́̿ͮǵ˱ͮڂ˪ʡ͝͝ʡ˱ʄհڂͮʎ́ͽʄʎձڂĖɟͮ՟͝ڂˍ́́˅ڂǵͮڂ̵ǵ̿ͮڂ́ɿڂ́ͽ̿ڂɟΞɟ˱ͮڂɿˍ́΢ڂɎʡǵʄ̿ǵ˪ ǵ˱ɎڂɎʡ͝ɂ́Ξɟ̿ڂ΢ʎǵͮ՟͝ڂ΢̿́˱ʄմ


ԏձڂżɟǵɂͮ́̿͝ ԏԊ Ŵ̿ɟΞʡ́ͽ͝ˍΰհڂ΢ɟڂ͝ǵʡɎڂͮʎǵͮڂ̵̿́Ɏͽɂͮڂʡ˱Ξɟ˱ͮ́̿ΰڂ΢́ͽˍɎڂȻɟڂͽ̵ɎǵͮɟɎڂ΢ʎɟ˱ɟΞɟ̿ڂǵ ɂͽͮ́͝˪ɟ̿ڂǵɎɎ͝ڂǵ˱ڂʡͮɟ˪ڂͮ́ڂǵڂɂǵ̿ͮձڂƗʎǵͮڂ̵́͝ɟ͝ڂͮʎɟڂ̻ͽɟͮ͝ʡ́˱մڂʎ́΢ڂɎ́ڂ΢ɟ ˪ǵ˅ɟڂ͝ͽ̿ɟڂͮʎʡ͝ڂǵɂͮͽǵˍˍΰڂʎǵ̵̵ɟ˱͝ԬڂÄ˱ڂɟ͝͝ɟ˱ɂɟհڂ΢ɟڂ˱ɟɟɎڂǵڂ΢ǵΰڂͮ́ ǵͽͮ́˪ǵͮʡɂǵˍˍΰڂ̿ɟǵɂͮڂ΢ʎɟ˱ڂǵ˱ڂɟΞɟ˱ͮڂʎǵ̵̵ɟ˱͝ڂͮ́ڂɂ́˱ͮʡ˱ͽɟڂͮʎɟڂɿˍ́΢ձڂ͝ ΰ́ͽ՟Ξɟڂʄͽɟ͝͝ɟɎڂɿ̿́˪ڂͮʎɟڂͮʡͮˍɟհڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂɂˍǵ͝͝ɟ͝ڂǵ̿ɟڂɂǵˍˍɟɎڂ̿ɟǵɂͮ́̿͝ձ ľͮʎɟ̿ڂ̵̵́ͽˍǵ̿ڂ˱ǵ˪ɟ͝ڂɿ́̿ڂͮʎɟڂ͝ǵ˪ɟڂɂ́˱ɂɟ̵ͮڂǵ̿ɟڂգ̵̿́ɂɟ͝͝ڂ˪ǵ˱ǵʄɟ̿դڂ́̿ գ̵́ˍʡɂΰդնڂ́͝˪ɟͮʡ˪ɟ͝ڂΰ́ͽڂɂǵ˱ڂ͝ɟɟڂͮʎɟ˪ڂȻɟʡ˱ʄڂͽ͝ɟɎڂͮ́ڂɂ̿ɟǵͮɟڂգ͝ǵʄǵ͝դհڂǵ ̵ͮ́ʡɂڂ΢ɟ՟ˍˍڂͮ́ͽɂʎڂʡ˱ڂǵ˱́ͮʎɟ̿ڂɂʎǵ̵ͮɟ̿ձڂÄ՟˪ڂ˪ǵ˅ʡ˱ʄڂ͝ͽ̿ɟڂͮ́ڂˍʡͮ͝ڂǵˍˍڂͮʎɟ͝ɟ ˱ǵ˪ɟ͝հڂȻɟɂǵͽ͝ɟڂɎɟ̵ɟ˱Ɏʡ˱ʄڂ́˱ڂ΢ʎǵͮڂˍʡͮɟ̿ǵͮͽ̿ɟڂΰ́ͽڂ̿ɟǵɎڂ́̿ڂɿ̿ǵ˪ɟ΢́̿˅ڂΰ́ͽ ͽ͝ɟհڂͮʎɟΰڂǵ̿ɟڂ˱ǵ˪ɟɎڂɎʡɿɿɟ̿ɟ˱ͮˍΰձ ƗʎɟڂʡɎɟǵڂʡ͝ڂǵˍ΢ǵΰ͝ڂͮʎɟڂ͝ǵ˪ɟհڂͮʎ́ͽʄʎմڂͮʎɟ͝ɟڂɂˍǵ͝͝ɟ͝ڂ̵̿́ΞʡɎɟڂǵڂ˪ɟɂʎǵ˱ʡ͝˪ ͮ́ڂ˅ɟɟ̵ڂͮʎɟڂɟΞɟ˱ͮڂɿˍ́΢ڂʄ́ʡ˱ʄڂ΢ʡͮʎ́ͽͮڂͽ͝ɟ̿ڂʡ˱ͮɟ̿ǵɂͮʡ́˱͝ձڂÄ˱ڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿հ ΢ɟ՟ˍˍڂȻͽʡˍɎڂ́͝˪ɟڂ̿ɟǵɂͮ́̿͝ڂͮ́ʄɟͮʎɟ̿ڂǵ˱ɎڂɎʡ͝ɂ́Ξɟ̿ڂ΢ʎǵͮڂͮʎɟΰڂǵˍˍ́΢ڂͽ͝ڂͮ́ڂɎ́ձ ʡ̿ͮ͝հڂ΢ɟ՟ˍˍڂʎǵΞɟڂͮ́ڂ˪ǵ˅ɟڂǵڂɿɟ΢ڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ́ͽ̿ڂɎʡǵʄ̿ǵ˪ձ


ԏձڂżɟǵɂͮ́̿͝ ԏԋ Ėɟͮ՟͝ڂͮ͝ǵ̿ͮڂȻΰڂǵɎɎʡ˱ʄڂǵɂͮʡ́˱͝ڂͮ́ڂʡͮմڂͮʎɟڂɂˍǵ͝͝ɟ͝ڂͮʎǵͮڂͮ̿ʡʄʄɟ̿ɟɎڂͮʎɟڂɟΞɟ˱ͮ͝ձ Ǔ́ͽ՟ˍˍڂ˱́ͮɟڂͮʎǵͮڂ́ɿͮɟ˱ڂͮʎɟڂǵɂͮʡ́˱ڂ˱ǵ˪ɟڂǵ˱ɎڂɟΞɟ˱ͮڂ˱ǵ˪ɟڂǵ̿ɟڂ͝ʡ˪ʡˍǵ̿ڂͮ́ڂɟǵɂʎ ́ͮʎɟ̿ձ ^Ξɟ˱ڂͮʎ́ͽʄʎڂͮʎɟڂ˱ǵ˪ɟ͝ڂǵ̿ɟڂ̿ɟˍǵͮɟɎհڂʡͮ՟͝ڂʡ˪̵́̿ͮǵ˱ͮڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂͮʎɟ Ɏʡɿɿɟ̿ɟ˱ɂɟ͝ڂȻɟͮ΢ɟɟ˱ڂͮʎɟ˪մڂǵɂͮʡ́˱͝ڂǵ̿ɟڂͽ͝ɟɎڂͮ́ڂ͝ɟͮڂͽ̵ڂǵ˱Ɏڂ̵̿ɟ̵ǵ̿ɟڂͮʎɟ ͝ɂɟ˱ɟհڂ΢ʎʡˍɟڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂǵڂͮ͝ǵͮɟ˪ɟ˱ͮڂͮʎǵͮڂ́͝˪ɟͮʎʡ˱ʄڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂ́ͽ̿ ͝ΰͮ͝ɟ˪ձڂǓ́ͽڂɂ́ͽˍɎڂ͝ǵΰڂͮʎǵͮڂǵɂͮʡ́˱͝ڂǵ̿ɟڂͮʎɟڂգͽ͝ɟ̿ڂʡ˱ͮɟ̿ɿǵɂɟդڂɿ́̿ڂɎɟΞɟˍ̵́ɟ̿͝ ΢ʎ́ڂǵ̿ɟڂȻͽʡˍɎʡ˱ʄڂɂ́˱ͮ̿́ˍˍɟ̿͝հڂʽ́Ȼ͝հڂɟͮɂձնڂʡͮ՟͝ڂǵڂ΢ǵΰڂͮ́ڂ̿ɟǵɂʎڂʡ˱ͮ́ڂͮʎɟ ͽ˱Ɏɟ̿ˍΰʡ˱ʄڂ͝ΰͮ͝ɟ˪ձ


ԏձڂżɟǵɂͮ́̿͝ ԏԍ ˍ́͝ڂ˱́ͮɟڂͮʎǵͮڂǵɂɂ́̿Ɏʡ˱ʄڂͮ́ڂͮʎɟڂ́ɿɿʡɂʡǵˍڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂʄ̿ǵ˪˪ǵ̿հڂͮʎɟڂȻˍͽɟ ɂǵ̿Ɏ͝ڂ͝ʎ́ͽˍɎڂȻɟڂɂǵˍˍɟɎڂգɂ́˪˪ǵ˱Ɏ͝դձڂǆɟ՟ˍˍڂɎʡ͝ɂͽ͝͝ڂͮʎɟڂɎʡɿɿɟ̿ɟ˱ɂɟ͝ Ȼɟͮ΢ɟɟ˱ڂǵɂͮʡ́˱͝ڂǵ˱Ɏڂɂ́˪˪ǵ˱Ɏ͝ڂʡ˱ڂɂʎǵ̵ͮɟ̿ڂԆԊձڂ́̿ڂ˱́΢հڂ΢ɟڂɂǵ˱ڂǵ͝͝ͽ˪ɟ ͮʎɟΰڂǵ̿ɟڂͮʎɟڂ͝ǵ˪ɟձ Ɖ̵ɟǵ˅ʡ˱ʄڂ́ɿڂɎɟΞɟˍ̵́ɟ̿͝ڂͽ͝ʡ˱ʄڂǵɂͮʡ́˱͝ڂʡ˱ڂɂ́˱ͮ̿́ˍˍɟ̿͝մڂͮʎɟ̿ɟ՟͝ڂǵ˱́ͮʎɟ̿ڂͮΰ̵ɟ ́ɿڂͮ͝ʡɂ˅ΰڂ˱́ͮɟڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂǵɎɎڂͮ́ڂ́ͽ̿ڂɎʡǵʄ̿ǵ˪ձڂƗʎɟ͝ɟڂ́˱ɟ͝ڂǵ̿ɟڂͽ͝ɟɎڂͮ́ Ξʡ͝ͽǵˍʡφɟڂ΢ʎɟ̿ɟڂ́̿ڂȻΰڂ΢ʎ́ڂǵɂͮʡ́˱͝ڂǵ̿ɟڂͮ̿ʡʄʄɟ̿ɟɎձڂƗʎʡ͝ڂɂ́ͽˍɎհڂɿ́̿ڂɟΫǵ˪̵ˍɟհ Ȼɟڂǵڂͽ͝ɟ̿ڂ͝ɟ˱Ɏʡ˱ʄڂǵ˱ڂ ƗƗŴڂ̿ɟ̻ͽɟͮ͝ڂΞʡǵڂǵڂɂ́˱ͮ̿́ˍˍɟ̿մ


ԏձڂżɟǵɂͮ́̿͝ ԏԎ Äͮ՟͝ڂ̵̿ɟͮͮΰڂɂˍɟǵ̿ڂͮʎǵͮڂǵˍˍڂɂǵ̿ͮڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮʎɟڂɎʡ̿ɟɂͮڂ̿ɟ͝ͽˍͮڂ́ɿڂǵڂͽ͝ɟ̿ڂɂˍʡɂ˅ʡ˱ʄڂǵ Ȼͽͮͮ́˱ڂ́͝˪ɟ΢ʎɟ̿ɟڂ́˱ڂͮʎɟڂ΢ɟȻ͝ʡͮɟձڂƉ́ڂ΢ʎǵͮڂǵȻ́ͽͮڂ˪ǵ˱ǵʄʡ˱ʄڂ̵̿́Ɏͽɂͮ ʡ˱Ξɟ˱ͮ́̿ΰԬڂ^Ξɟ̿ΰڂͮʡ˪ɟڂǵ˱ڂʡͮɟ˪ڂʄɟͮ͝ڂǵɎɎɟɎڂ́̿ڂ̿ɟ˪́ΞɟɎհڂ΢ɟڂ͝ʎ́ͽˍɎڂͽ̵Ɏǵͮɟ ͮʎɟڂʡ˱Ξɟ˱ͮ́̿ΰڂǵɂɂ́̿Ɏʡ˱ʄˍΰձڂƗʎɟ͝ɟڂǵ̿ɟڂͮʎɟڂ̵ˍǵɂɟ͝ڂ΢ɟ՟ˍˍڂͽ͝ɟڂ̿ɟǵɂͮ́̿͝ձ żɟǵɂͮ́̿͝ڂǵ̿ɟڂǵɂͮͽǵˍˍΰڂ˱́ͮʎʡ˱ʄڂ˪́̿ɟڂͮʎǵ˱ڂ˱́̿˪ǵˍڂɟΞɟ˱ͮڂˍʡͮ͝ɟ˱ɟ̿͝ձڂƣ˱ˍʡ˅ɟ ̵̿́ʽɟɂͮ́̿͝հڂ̿ɟǵɂͮ́̿͝ڂ΢́˱՟ͮڂȻɟڂ̿ɟ̵ˍǵΰɟɎհڂ́͝ڂͮʎɟΰڂǵ̿ɟڂ́˱ˍΰڂ̿ͽ˱ڂ́˱ɂɟڂǵɿͮɟ̿ڂǵ˱ ɟΞɟ˱ͮڂʡ͝ڂɎʡ̵͝ǵͮɂʎɟɎձڂƗʎʡ͝ڂʡ͝ڂͮʎɟڂ̵ɟ̿ɿɟɂͮڂ˪ɟɂʎǵ˱ʡ͝˪ڂɿ́̿ڂͮ̿ʡʄʄɟ̿ʡ˱ʄڂǵ˱ڂɟΞɟ˱ͮ ǵͽͮ́˪ǵͮʡɂǵˍˍΰڂǵɿͮɟ̿ڂǵ˱́ͮʎɟ̿ڂ́˱ɟհڂʡ˱ڂ́ͽ̿ڂɂǵ͝ɟմڂͽ̵Ɏǵͮʡ˱ʄڂͮʎɟڂʡ˱Ξɟ˱ͮ́̿ΰڂǵɿͮɟ̿ ǵ˱ڂʡͮɟ˪ڂ΢ǵ͝ڂǵɎɎɟɎڂ́̿ڂ̿ɟ˪́ΞɟɎձ


ԏձڂżɟǵɂͮ́̿͝ ԏԏ ʡ̿ͮ͝հڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɂ́˪̵ˍɟͮɟڂ́ͽ̿ڂɎʡǵʄ̿ǵ˪ڂɿͽ̿ͮʎɟ̿հڂǵ˱Ɏڂͮʎɟ˱ڂ΢ɟ՟ˍˍڂɂ́Ɏɟڂ́ͽ̿ ɿʡ̿ͮ͝ڂ̿ɟǵɂͮ́̿ձڂƗʎɟڂɂ́˱Ξɟ˱ͮʡ́˱ڂ΢ʡͮʎʡ˱ڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂʡ͝ڂͮ́ڂͽ͝ɟڂ̵ͽ̵̿ˍɟڂ˱́ͮɟ͝ ɿ́̿ڂͮʎɟ͝ɟڂͮΰ̵ɟ͝ڂ́ɿڂǵͽͮ́˪ǵͮʡɂڂ̵̿́ɂɟ͝͝ɟ͝ڂͮʎǵͮڂͮ̿ʡʄʄɟ̿ڂ́͝˪ɟͮʎʡ˱ʄڂɟˍ͝ɟձڂÄɿڂΰ́ͽ ͝ǵΰڂգ΢ʎɟ˱ڂͮʎʡ͝ڂʎǵ̵̵ɟ˱ɟɎհڂͮʎɟ˱ڂͮʎǵͮڂ͝ʎ́ͽˍɎڂʎǵ̵̵ɟ˱ڂ˱ɟΫͮդհڂΰ́ͽڂ͝ʎ́ͽˍɎڂͽ͝ɟ ǵڂ̵ͽ̵̿ˍɟڂ˱́ͮɟձ ͝ڂΰ́ͽڂɂǵ˱ڂ͝ɟɟհڂÄڂ̵̿ɟɿɟ̿ڂͮ́ڂͽ͝ɟڂΞɟ̿ΰڂɂˍɟǵ̿ڂ˱ǵ˪ɟ͝ڂʎɟ̿ɟհڂɟΞɟ˱ڂͮʎ́ͽʄʎڂͮʎɟΰ ǵ̿ɟڂǵڂȻʡͮڂˍ́˱ʄɟ̿ձڂÄڂɿʡ˱Ɏڂʡͮڂɟ͝͝ɟ˱ͮʡǵˍڂɿ́̿ڂǵڂ˱ǵ˪ɟڂͮ́ڂȻɟڂǵȻ́͝ˍͽͮɟˍΰڂɂˍɟǵ̿ڂǵȻ́ͽͮ ΢ʎǵͮڂʡͮڂɎ́ɟ͝մڂգͮʎʡ͝ڂʡ͝ڂͮʎɟڂ̿ɟǵɂͮ́̿ڂͮʎǵͮڂʎǵ˱Ɏˍɟ͝ڂʡ˱Ξɟ˱ͮ́̿ΰڂͽ̵Ɏǵͮɟ͝ڂ΢ʎɟ˱ڂǵ ɂǵ̿ͮڂʡͮɟ˪ڂʡ͝ڂǵɎɎɟɎդڂ͝ɟɟ˪͝ڂͮ́ڂ˪ɟڂˍʡ˅ɟڂͮʎɟڂȻɟͮ͝ڂɎɟ͝ɂ̿ʡ̵ͮʡ́˱ڂ̵́͝͝ʡȻˍɟձ


ԏձڂżɟǵɂͮ́̿͝ ԏԐ ǆɟ՟ˍˍڂǵˍ́͝ڂǵɎɎڂ́͝˪ɟڂǵ̿̿́΢͝ڂȻɟͮ΢ɟɟ˱ڂͮʎɟڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂͮʎɟڂɂ́̿̿ɟ̵́͝˱Ɏʡ˱ʄ ̿ɟǵɂͮ́̿͝ڂͮ́ڂɂˍǵ̿ʡɿΰڂͮʎʡ͝ڂɿˍ́΢մ


ԏձڂżɟǵɂͮ́̿͝ Ԑԅ ĩ́΢ڂͮʎǵͮڂ΢ɟڂ˅˱́΢ڂͮʎɟڂɿˍ́΢ڂ́ɿڂ́ͽ̿ڂɟΞɟ˱ͮڂɎʡǵʄ̿ǵ˪հڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂ΢̿ʡͮɟڂͮʎɟ ǵɂͮͽǵˍڂɂ́ɎɟձڂĖɟͮ՟͝ڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂǵ˱ڂɟ˪̵ͮΰڂ̿ɟǵɂͮ́̿ڂɂˍǵ͝͝մ Ɨɟɂʎ˱ʡɂǵˍˍΰհڂʡͮ՟͝ڂ̵́͝͝ʡȻˍɟڂͮ́ڂʎǵΞɟڂ͝ɟΞɟ̿ǵˍڂˍʡͮ͝ɟ˱ɟ̿͝ڂʡ˱ڂ́˱ɟڂ̿ɟǵɂͮ́̿հڂȻͽͮ Ȼɟɂǵͽ͝ɟڂͮʎɟΰڂǵ̿ɟڂ͝ͽɂʎڂǵڂɂ̿ͽɂʡǵˍڂ̵ǵ̿ͮڂʡ˱ڂ˪ǵ˱ǵʄʡ˱ʄڂͮʎɟڂ̵̿́ɂɟ͝͝ڂɿˍ́΢հڂÄڂɿʡ˱Ɏ ʡͮڂȻɟͮ͝ڂͮ́ڂ́˱ˍΰڂʎǵΞɟڂ́˱ɟڂˍʡͮ͝ɟ˱ɟ̿ڂ̵ɟ̿ڂ̿ɟǵɂͮ́̿ձڂÄ˱ڂͮʎʡ͝ڂɂǵ͝ɟմڂ΢ɟڂ΢ǵ˱ͮڂͮ́ڂˍʡͮ͝ɟ˱ ɿ́̿ڂͮʎɟڂ ڂɟΞɟ˱ͮհڂǵ˱Ɏڂ̿ɟ˪́ΞɟڂǵΞǵʡˍǵȻˍɟڂʡ˱Ξɟ˱ͮ́̿ΰڂǵ͝ڂͮʎɟ ̿ɟ͝ͽˍͮձ Äɿڂ΢ɟڂ΢ɟ̿ɟڂͮ́ڂɎɟ͝ɂ̿ʡȻɟڂͮʎʡ͝ڂ̿ɟǵɂͮ́̿հڂ΢ɟ՟Ɏڂ͝ǵΰڂ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟڂգ΢ʎɟ˱ڂǵڂɂǵ̿ͮ ʡͮɟ˪ڂʡ͝ڂǵɎɎɟɎհڂ΢ɟ՟ˍˍڂˍ́́˅ڂͽ̵ڂͮʎɟڂ̵̿́Ɏͽɂͮڂǵ́͝͝ɂʡǵͮɟɎڂ΢ʡͮʎڂͮʎǵͮڂɂǵ̿ͮڂʡͮɟ˪ڂǵ˱Ɏ ̿ɟ˪́Ξɟڂʡͮ͝ڂʡ˱Ξɟ˱ͮ́̿ΰդձ


ԏձڂżɟǵɂͮ́̿͝ ԐԆ Ɨʎʡ͝ڂʡ͝ڂǵڂΞɟ̿ΰڂ͝ʡ˪̵ˍɟڂɟΫǵ˪̵ˍɟհڂͮʎ́ͽʄʎձڂĖɟͮ՟͝ڂ˪ǵ˅ɟڂʡͮڂǵڂȻʡͮڂ˪́̿ɟڂʡ˱ͮɟ̿ɟͮ͝ʡ˱ʄձ Ėɟͮ՟͝ڂ͝ǵΰڂ˱́ͮڂɟΞɟ̿ΰڂ̵̿́Ɏͽɂͮڂʎǵ͝ڂʡ˱Ξɟ˱ͮ́̿ΰհڂʡ˱ͮ͝ɟǵɎڂ́͝˪ɟڂʎǵΞɟڂǵ˱ڂɟ˱Ɏˍɟ͝͝ ͝ͽ̵̵ˍΰڂԲͮʎʡ˱˅ڂǵȻ́ͽͮڂɎʡʄʡͮǵˍڂ̵̿́Ɏͽɂͮ͝ԳձڂǓ́ͽڂɂǵ˱ڂɂʎɟɂ˅ڂɿ́̿ڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿ ɂ́˱Ɏʡͮʡ́˱͝ڂʡ˱ڂǵڂ̿ɟǵɂͮ́̿ڂǵ˱Ɏڂǵɂͮڂǵɂɂ́̿Ɏʡ˱ʄˍΰմ


ԏձڂżɟǵɂͮ́̿͝ Ԑԇ ǆʎʡˍɟڂ˪́Ξʡ˱ʄڂͮʎɟڂɟΞɟ˱ͮڂɿˍ́΢ڂɿ́̿΢ǵ̿Ɏڂʡ͝ڂǵڂɂ̿ͽɂʡǵˍڂͮǵ͝˅ڂ́ɿڂ̿ɟǵɂͮ́̿͝հڂͮʎɟΰڂɂǵ˱ ʎǵ˱Ɏˍɟڂ́ͮʎɟ̿ڂͮʎʡ˱ʄ͝ڂǵ͝ڂ΢ɟˍˍձڂÄ˪ǵʄʡ˱ɟڂΰ́ͽڂʎǵΞɟڂͮ́ڂ͝ɟ˱Ɏڂǵڂ˪ǵʡˍڂͮ́ڂͮʎɟ ɂͽͮ́͝˪ɟ̿ڂǵ͝ڂͮʎɟڂ̿ɟ͝ͽˍͮڂ́ɿڂͮʎɟڂ ڂɟΞɟ˱ͮնڂΰ́ͽڂ΢́ͽˍɎ˱՟ͮڂ΢ǵ˱ͮ ͮʎʡ͝ڂ˪ǵʡˍڂͮ́ڂȻɟڂ̿ɟՈ͝ɟ˱ͮڂɟΞɟ̿ΰڂͮʡ˪ɟڂɟΞɟ˱ͮ͝ڂ΢ɟ̿ɟڂ̿ɟ̵ˍǵΰɟɎձڂÄͮڂ́˱ˍΰڂ˱ɟɟɎ͝ڂͮ́ ʎǵ̵̵ɟ˱ڂ́˱ɂɟհڂǵ˱Ɏڂͮʎǵͮ՟͝ڂɟΫǵɂͮˍΰڂ΢ʎǵͮڂ΢ɟ՟Ɏڂͽ͝ɟڂǵڂ̿ɟǵɂͮ́̿ڂɿ́̿ձڂƉͽɂʎڂǵ ̿ɟǵɂͮ́̿ڂ΢́ͽˍɎڂˍ́́˅ڂˍʡ˅ɟڂͮʎʡ͝մ


ԏձڂżɟǵɂͮ́̿͝ Ԑԉ Ɨɟͮ͝ʡ˱ʄڂ̿ɟǵɂͮ́̿͝ڂ́˱ڂͮʎɟʡ̿ڂ́΢˱ڂʡ͝ڂΞɟ̿ΰڂ͝ʡ˪ʡˍǵ̿ڂͮ́ڂͽ˱ʡͮڂͮɟͮ͝ʡ˱ʄڂ̵̿́ʽɟɂͮ́̿͝մڂ΢ɟ ɂǵ˱ڂ˪ǵ˱ͽǵˍˍΰڂ˪ǵ˅ɟڂǵڂ̿ɟǵɂͮ́̿ڂʡ˱ͮ͝ǵ˱ɂɟհڂǵ˱Ɏڂ̵ǵ͝͝ڂʡͮڂǵ˱ڂɟΞɟ˱ͮձڂÄͮڂɂ́ͽˍɎڂˍ́́˅ ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟڂͮʎʡ͝մ ĩ́ͮɟڂͮʎǵͮڂ̿ɟǵɂͮ́̿͝ڂ΢ʡˍˍڂ̵̿́ȻǵȻˍΰڂǵˍ΢ǵΰ͝ڂɎɟǵˍڂ΢ʡͮʎڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂǵ˱Ɏڂͮʎǵͮ՟͝ ΢ʎΰڂɿǵ˅ʡ˱ʄڂ́̿ڂ˪́ɂ˅ʡ˱ʄڂ΢ʡˍˍڂȻɟڂɂ̿ͽɂʡǵˍڂ΢ʡͮʎڂͮʎɟ˪ձڂƗʎɟ̿ɟ՟͝ڂǵڂ̵͝ɟɂʡɿʡɂڂʡ͝͝ͽɟ ΢ʡͮʎڂͮʎǵͮڂ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂͽ͝ʡ˱ʄڂǵɂͮʡ́˱͝մڂͮʎɟΰڂǵ̿ɟڂɎʡɿɿʡɂͽˍͮڂͮ́ڂ˪́ɂ˅ձڂǆɟ՟ˍˍ Ɏʡ͝ɂͽ͝͝ڂͮʎɟ͝ɟڂ͝ʎ́̿ͮɂ́˪ʡ˱ʄ͝ڂʡ˱ڂͮʎɟڂɂ́˪˪ǵ˱ɎڂȻͽ͝ڂɂʎǵ̵ͮɟ̿ձ @ɟ͝ʡɎɟ͝ڂͮɟͮ͝ʡ˱ʄڂͮʎɟڂ̿ɟǵɂͮ́̿ڂʡͮ͝ɟˍɿհڂ΢ɟڂǵˍ́͝ڂ΢ǵ˱ͮڂͮ́ڂͮɟͮ͝ڂ΢ʎɟͮʎɟ̿ڂʡͮڂʎǵ˱Ɏˍɟ͝ ͮʎɟڂ̿ʡʄʎͮڂɟΞɟ˱ͮձڂÄڂ̵̿ɟɿɟ̿ڂͮ́ڂ΢̿ʡͮɟڂǵڂɿɟ΢ڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝͝ڂͮ́ڂɂʎɟɂ˅ڂ΢ʎɟͮʎɟ̿ ͮʎɟڂ΢ʎ́ˍɟڂɿˍ́΢ڂ΢́̿˅͝ձڂÄ՟ˍˍڂ͝ʎ́΢ڂʎ́΢ڂͮ́ڂ΢̿ʡͮɟڂ͝ͽɂʎڂͮɟͮ͝͝ڂǵͮڂͮʎɟڂɟ˱Ɏڂ́ɿڂͮʎɟ ˱ɟΫͮڂɂʎǵ̵ͮɟ̿հڂȻɟɂǵͽ͝ɟڂʡͮڂȻ̿ʡ˱ʄ͝ڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮ́ʄɟͮʎɟ̿ձ


ԏձڂżɟǵɂͮ́̿͝ ԐԊ ͝ڂΰ́ͽڂɂǵ˱ڂʡ˪ǵʄʡ˱ɟհڂ̿ɟǵɂͮ́̿͝ڂǵ̿ɟڂǵ˱ڂʡ˱Ɏʡ̵͝ɟ˱͝ǵȻˍɟڂ̵ǵ̿ͮڂ́ɿڂ́ͽ̿ڂɟΞɟ˱ͮՈ Ɏ̿ʡΞɟ˱ڂͮ́́ˍ͝ɟͮձڂƗʎɟΰڂ˪ǵ˅ɟڂɂ́˪̵ˍɟΫڂ̵̿́ɂɟ͝͝ڂɿˍ́΢͝ڂ̵́͝͝ʡȻˍɟڂǵ˱Ɏڂͮ͝ʡˍˍڂǵˍˍ́΢ ɿ́̿ڂǵڂɎɟɂ́ͽ̵ˍɟɎհڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪ձ Ɨʎɟ̿ɟڂʡ͝ڂ́˱ɟڂ˪́̿ɟڂ˪ʡ͝͝ʡ˱ʄڂ̵ʡɟɂɟڂ΢ɟڂ˱ɟɟɎڂͮ́ڂˍ́́˅ڂǵͮڂʡ˱ՈɎɟ̵ͮʎհڂǵ˱Ɏڂͮʎǵͮ ́˱ɟڂ΢ɟ՟ˍˍڂɂ́Ξɟ̿ڂʡ˱ڂͮʎɟڂ˱ɟΫͮڂɂʎǵ̵ͮɟ̿ձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԑԋ ڂɂ́˪˪́˱ڂͽ͝ɟڂɂǵ͝ɟڂʡ˱ڂǵ˱ΰڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʡ͝ڂͮ́ڂ˪ǵ˅ɟڂɎɟɂʡ͝ʡ́˱͝ڂȻǵ͝ɟɎڂ́˱ ͮ͝ǵͮɟձڂ́̿ڂɟΫǵ˪̵ˍɟմڂգǵڂɂǵ̿ͮڂɂǵ˱˱́ͮڂȻɟڂɂʎɟɂ˅ɟɎڂ́ͽͮڂ΢ʎɟ˱ڂʡͮ՟͝ڂɟ˪̵ͮΰդڂ́̿ڂգǵ ɂǵ̿ͮڂ͝ʎ́ͽˍɎڂǵͮڂˍɟǵͮ͝ڂʎǵΞɟڂӧԇԅڂʡ˱ڂʡͮڂȻɟɿ́̿ɟڂɿ̿ɟɟڂ͝ʎʡ̵̵ʡ˱ʄդձڂǆɟڂ͝ʎ́ͽˍɎ Ɏʡ͝ɂͽ͝͝ڂ΢ʎɟ̿ɟڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂʎǵ˱Ɏˍɟڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ͽˍɟ͝ձ ƣ˱ͮʡˍڂ˱́΢հڂ΢ɟ՟ΞɟڂȻɟɟ˱ڂʡ˱ͮɟ̿ǵɂͮʡ˱ʄڂ΢ʡͮʎڂǵʄʄ̿ɟʄǵͮɟ͝ڂǵ˱Ɏڂͮʎɟʡ̿ڂ̿ɟˍǵͮɟɎ ̵̿́ʽɟɂͮʡ́˱͝ڂΞʡǵڂǵɂͮʡ́˱͝հڂ́͝ڂͮʎɟΰڂǵ̿ɟڂ̵̿́ȻǵȻˍΰڂͮʎɟڂɿʡ̿ͮ͝ڂʡɎɟǵڂͮʎǵͮڂɂ́˪ɟ͝ڂͮ́ ˪ʡ˱Ɏڂ́˱ڂ΢ʎɟ̿ɟڂͮ́ڂʎǵ˱ɎˍɟڂȻͽ͝ʡ˱ɟ͝͝ڂˍ́ʄʡɂձڂÄͮ՟͝ڂ˱́ͮڂͮʎɟڂʡɎɟǵˍڂ̵ˍǵɂɟհڂͮʎ́ͽʄʎմ ǵɂͮʡ́˱͝ڂǵ̿ɟڂǵˍ̿ɟǵɎΰڂɂ́˱ɂɟ̿˱ɟɎڂ΢ʡͮʎڂͮ̿ǵ˱͝ˍǵͮʡ˱ʄڂͽ͝ɟ̿ڂʡ˱̵ͽͮڂͮ́ڂͮ̿͝ͽɂͮͽ̿ɟɎ Ɏǵͮǵڂͮʎǵͮڂ́ͽ̿ڂɟΞɟ˱ͮ͝ڂɂǵ˱ڂ΢́̿˅ڂ΢ʡͮʎձڂ͝ڂ΢ɟˍˍڂǵ͝ڂͮʎǵͮհڂͮʎʡ͝ڂǵ̵̵̿́ǵɂʎڂ΢́ͽˍɎ ̵̿͝ɟǵɎڂɂ́̿ɟڂȻͽ͝ʡ˱ɟ͝͝ڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂǵɂ̿́͝͝ڂ͝ɟΞɟ̿ǵˍڂɂˍǵ͝͝ɟ͝ڂǵ˱Ɏڂ́ɿͮɟ˱ڂ̿ɟ͝ͽˍͮ ʡ˱ڂɂ́ɎɟڂɎͽ̵ˍʡɂǵͮʡ́˱ձ Ėɟͮ՟͝ڂɟ˱ͮɟ̿ͮǵʡ˱ڂͮʎɟڂʡɎɟǵڂ́ɿڂʎǵΞʡ˱ʄڂ́˱ɟڂɟ˱ͮ̿ΰڂ̵́ʡ˱ͮڂʡ˱ͮ́ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟհڂ́˱ɟ ͮʎǵͮڂ˅˱́΢͝ڂǵȻ́ͽͮڂǵˍˍڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ͽˍɟ͝ڂǵ˱Ɏڂɂǵ˱ڂʡ˱ͮɟ̿ǵɂͮڂ΢ʡͮʎڂͮʎɟڂͽ˱Ɏɟ̿ˍΰʡ˱ʄ ɂ́ɎɟձڂƗʎɟڂSSSڂɂ́˪˪ͽ˱ʡͮΰڂɂǵˍˍ͝ڂͮʎʡ͝ڂɂ́˱ɂɟ̵ͮڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂ ɟ̿ɟ՟͝ ġǵ̿ͮʡ˱ڂ́΢ˍɟ̿ڂǵʄǵʡ˱հڂɟΫ̵ˍǵʡ˱ʡ˱ʄڂͮʎɟ˪մ ˱ڂǵʄʄ̿ɟʄǵͮɟڂ΢ʡˍˍڂʎǵΞɟڂ́˱ɟڂ́ɿڂʡͮ͝ڂɂ́˪̵́˱ɟ˱ͮڂ́Ȼʽɟɂͮ͝ڂȻɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟ ̿́́ͮձڂ˱ΰڂ̿ɟɿɟ̿ɟ˱ɂɟ͝ڂɿ̿́˪ڂ́ͽͮ͝ʡɎɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ͝ʎ́ͽˍɎڂ́˱ˍΰڂʄ́ڂͮ́ڂͮʎɟ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂƗʎɟڂ̿́́ͮڂɂǵ˱ڂͮʎͽ͝ڂɟ˱͝ͽ̿ɟڂͮʎɟڂʡ˱ͮɟʄ̿ʡͮΰڂ́ɿڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟ ǵ͝ڂǵڂ΢ʎ́ˍɟձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԑԍ ǆɟڂɂǵ˱ڂͮ͝ʡˍˍڂͽ͝ɟڂǵɂͮʡ́˱͝ڂǵ͝ڂǵڂ΢ǵΰڂͮ́ڂʡ˱ͮɟ̿ǵɂͮڂ΢ʡͮʎڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂȻͽͮ ͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ڂͮʎɟڂɂ́̿ɟڂɂ́˪̵́˱ɟ˱ͮڂͮ́ڂʡ˱ͮɟ̿ǵɂͮڂ΢ʡͮʎձ Ėɟͮ՟͝ڂˍ́́˅ڂǵͮڂǵ˱ڂɟΫǵ˪̵ˍɟմڂգǵڂɂǵ̿ͮڂɂǵ˱˱́ͮڂȻɟڂɂʎɟɂ˅ɟɎڂ́ͽͮڂʡɿڂͮʎɟ̿ɟڂǵ̿ɟڂ˱́ ʡͮɟ˪͝ڂʡ˱ڂʡͮդձڂľ̿ʡʄʡ˱ǵˍˍΰհڂͮʎɟڂ ڂǵɂͮʡ́˱ڂ΢́ͽˍɎڂʎǵΞɟڂˍ́́˅ɟɎ ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟڂͮʎʡ͝մ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԐԎ Ėɟͮ՟͝ڂͮ͝ǵ̿ͮڂȻΰڂɂ̿ɟǵͮʡ˱ʄڂ́ͽ̿ڂɿʡ̿ͮ͝ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏڂ˪́Ξɟڂ́͝˪ɟڂɂ́Ɏɟ ǵ̿́ͽ˱ɎձڂƗʎʡ͝ڂʡ͝ڂͮʎɟڂ մ Ɨʎɟڂɿʡ̿ͮ͝ڂͮʎʡ˱ʄڂͮ́ڂ˱́ͮɟڂʡ͝ڂͮʎǵͮڂ ڂɟΫͮɟ˱Ɏ͝ڂɿ̿́˪ڂͮʎɟ ǵȻͮ̿͝ǵɂͮڂ ڂɂˍǵ͝͝ձڂƉʡ˪ʡˍǵ̿ڂͮ́ڂ̵̿́ʽɟɂͮ́̿͝ڂǵ˱Ɏڂ̿ɟǵɂͮ́̿͝հڂͮʎʡ͝ ɂˍǵ͝͝ڂǵɎɎ͝ڂȻǵ͝ʡɂڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂʡ˱ڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂɟΞɟ˱ͮ͝ձڂƉ̵ɟɂʡɿʡɂǵˍˍΰհڂʡͮڂǵɎɎ͝ ǵڂ ڂ˪ɟͮʎ́Ɏڂ΢ʎʡɂʎڂ΢ɟڂ͝ʎ́ͽˍɎڂͽ͝ɟڂʡ˱ͮ͝ɟǵɎڂ́ɿڂɂǵˍˍʡ˱ʄڂ Ɏʡ̿ɟɂͮˍΰڂ́˱ڂͮʎɟڂɟΞɟ˱ͮձ ľ˱ڂ̵ͮ́ڂ́ɿڂͮ́̿͝ʡ˱ʄڂǵ˱ɎڂɎʡ̵͝ǵͮɂʎʡ˱ʄڂɟΞɟ˱ͮ͝հڂ ڂɎ́ɟ͝ڂ́˱ɟڂ˪́̿ɟ ͮʎʡ˱ʄմڂʡͮڂǵͽͮ́˪ǵͮʡɂǵˍˍΰڂǵɎɎ͝ڂǵڂƣƣÄSڂͮ́ڂͮʎɟڂɟΞɟ˱ͮ͝ڂʡͮ՟͝ڂ̿ɟɂ́̿Ɏʡ˱ʄձڂƗʎʡ͝ڂƣƣÄS ʎǵ͝ڂǵڂΞɟ̿ΰڂʡ˪̵́̿ͮǵ˱ͮڂ̵ͽ̵̿́͝ɟհڂ́͝ڂˍɟͮ՟͝ڂɎʡ͝ɂͽ͝͝ڂʡͮڂʡ˱ڂɎɟ̵ͮʎձ ^Ξɟ̿ΰڂɂǵ̿ͮڂʎǵ͝ڂʡͮ͝ڂ́΢˱ڂͽ˱ʡ̻ͽɟڂʡɎɟ˱ͮʡɿʡɟ̿ձڂǆɟ՟Ξɟڂ͝ɟɟ˱ڂȻɟɿ́̿ɟڂͮʎǵͮڂ΢ɟ ʄɟ˱ɟ̿ǵͮɟڂǵڂƣƣÄSڂ΢ʎɟ˱ڂɂǵˍˍʡ˱ʄڂͮʎɟڂ ڂǵɂͮʡ́˱հڂǵ˱Ɏڂ̵ǵ͝͝ڂͮʎǵͮ ƣƣÄSڂͮ́ڂ́ͽ̿ڂ ڂɟΞɟ˱ͮձڂÄ˱ڂͮʎɟڂɟ˱Ɏڂͮʎɟ̿ɟ՟͝ڂǵڂ̵̿́ʽɟɂͮ́̿ڂͮʎǵͮ ͽ͝ɟ͝ڂͮʎʡ͝ڂƣƣÄSڂǵ˱Ɏڂɂ̿ɟǵͮɟ͝ڂǵڂ˱ɟ΢ڂ ڂ̵̿́ʽɟɂͮʡ́˱ڂ΢ʡͮʎڂʡͮձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԑԏ Śɟ͝ڂͮʎʡ͝ڂƣƣÄSڂ́˱ˍΰڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂͮʎɟڂʡɎɟ˱ͮʡͮΰڂ́ɿڂͮʎɟڂ ڂ̵̿́ʽɟɂͮʡ́˱հڂ́̿ڂɎ́ɟ͝ ʡͮڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂ́͝˪ɟͮʎʡ˱ʄڂ˪́̿ɟԬڂǆʎɟ˱ڂ΢ɟڂͮʎʡ˱˅ڂǵȻ́ͽͮڂͮʎɟڂ˪ɟǵ˱ʡ˱ʄڂ́ɿڂգǵ ɂǵ̿ͮդհڂ΢ɟڂɂ́ͽˍɎڂ͝ǵΰڂʡͮ՟͝ڂ˪́̿ɟڂͮʎǵ˱ڂ́˱ˍΰڂʡͮ͝ڂ̵̿́ʽɟɂͮʡ́˱ձڂգڂɂǵ̿ͮդڂʡ͝ڂͮʎɟڂ̿ɟ͝ͽˍͮ ́ɿڂǵڂͮ̿͝ɟǵ˪ڂ́ɿڂɟΞɟ˱ͮ͝հڂ΢ʎɟ̿ɟڂǵڂ ڂ̵̿́ʽɟɂͮʡ́˱ڂʡ͝ڂ͝ʡ˪̵ˍΰڂ́˱ɟڂ́ɿڂͮʎɟڂ͝ʡɎɟ ɟɿɿɟɂͮ͝ڂ́ɿڂͮʎǵͮڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ձڂľͽ̿ڂɂǵ̿ͮڂʡ͝˱՟ͮڂʽͽͮ͝ڂ́˱ɟڂ̿́΢ڂʡ˱ڂǵڂɎǵͮǵȻǵ͝ɟڂ΢ʡͮʎ ǵڂƣƣÄSڂՈڂʡͮ՟͝ڂǵڂɂ́ˍˍɟɂͮʡ́˱ڂ́ɿڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ̵̿́ʽɟɂͮʡ́˱͝ձڂÄͮ՟͝ڂͮʎʡ͝ڂɂ́ˍˍɟɂͮʡ́˱ڂͮʎǵͮ ΢ɟڂɂǵˍˍڂͮʎɟڂգǵʄʄ̿ɟʄǵͮɟդհڂ́͝ڂ˱ǵͮͽ̿ǵˍˍΰڂͮʎɟڂƣƣÄSڂɿ́̿ڂգǵڂɂǵ̿ͮդڂɎ́ɟ͝˱՟ͮڂ́˱ˍΰ ʡɎɟ˱ͮʡɿΰڂ́˱ɟڂ̵̿́ʽɟɂͮʡ́˱հڂȻͽͮڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂǵ͝ڂǵڂ΢ʎ́ˍɟձڂÄͮ՟͝ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟ ̿́́ͮڂͮʎǵͮڂͮ́̿͝ɟ͝ڂͮʎʡ͝ڂƣƣÄSڂǵ˱Ɏڂǵͽͮ́˪ǵͮʡɂǵˍˍΰڂǵͮͮǵɂʎɟ͝ڂʡͮڂͮ́ڂǵˍˍڂ̿ɟɂ́̿ɎɟɎ ɟΞɟ˱ͮ͝ձ Ɖ́հڂ΢ʎɟ̿ɟڂɎ́ɟ͝ڂͮʎʡ͝ڂƣƣÄSڂɂ́˪ɟڂɿ̿́˪Ԭڂ^Ϋǵɂͮˍΰڂͮʎɟڂ͝ǵ˪ɟڂ̵ˍǵɂɟڂǵ͝ڂȻɟɿ́̿ɟմ ʡͮ՟͝ڂʄɟ˱ɟ̿ǵͮɟɎڂʡ˱ڂͮʎɟڂǵɂͮʡ́˱ڂ΢ʎɟ˱ڂʡ˱ʡͮʡǵˍʡφʡ˱ʄڂͮʎɟڂɂǵ̿ͮձڂÄ˱ͮ͝ɟǵɎڂ́ɿڂɎʡ̿ɟɂͮˍΰ ̵ǵ͝͝ʡ˱ʄڂʡͮڂͮ́ڂɟΞɟ˱ͮ͝հڂ΢ɟڂͽ͝ɟڂʡͮڂͮ́ڂ̿ɟͮ̿ʡɟΞɟڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮմ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԐԐ ÄɿڂͮʎɟڂƣƣÄSڂ́ɿڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ڂǵͮͮǵɂʎɟɎڂͮ́ڂǵˍˍڂ́ɿڂʡͮ͝ڂɟΞɟ˱ͮ͝հڂͮʎǵͮ ˪ɟǵ˱͝ڂ΢ɟڂɂǵ˱ڂǵˍ́͝ڂ̿ɟͮ̿ʡɟΞɟڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ˍΰڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂɿ̿́˪ڂͮʎɟ ɎǵͮǵȻǵ͝ɟڂɿ́̿ڂͮʎǵͮڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂƗʎ́͝ɟڂɟΞɟ˱ͮ͝ڂɂǵ˱ڂȻɟڂ̿ɟ̵ˍǵΰɟɎڂʡ˱ͮɟ̿˱ǵˍˍΰ ɟΞɟ̿ΰڂͮʡ˪ɟڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ڂ̿ɟͮ̿ʡɟΞɟɎձڂŚɟ͝ڂͮʎǵͮڂ́͝ͽ˱Ɏڂɿǵ˪ʡˍʡǵ̿ԬڂÄͮ՟͝ ɟΫǵɂͮˍΰڂ΢ʎǵͮڂ΢ɟڂɎʡɎڂ΢ʡͮʎڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝ձ Ɨʎɟ̿ɟ՟͝ڂ́˱ɟڂʡ˪̵́̿ͮǵ˱ͮڂɎʡɿɿɟ̿ɟ˱ɂɟհڂͮʎ́ͽʄʎմڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝ڂǵ̿ɟڂͽ͝ɟɎڂͮ́ڂ̻ͽɟ̿ΰ ͮʎɟڂɟΫʡͮ͝ʡ˱ʄڂɟΞɟ˱ͮ͝նڂͮʎɟΰڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂǵڂ̿ɟǵɎՈ́˱ˍΰڂ˪́Ɏɟˍڂ́ɿڂǵ˱ڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ձ ́΢ɟΞɟ̿հڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂ΢ʡˍˍڂͽ͝ɟڂͮʎ́͝ɟڂ̵̿ɟΞʡ́ͽ͝ڂɟΞɟ˱ͮ͝ڂͮ́ڂ˪ǵ˅ɟڂ˱ɟ΢ Ɏɟɂʡ͝ʡ́˱͝հڂ΢ʎʡɂʎڂ˪ɟǵ˱͝ڂͮʎǵͮڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂͮ͝ǵͮɟڂ͝ʎ́ͽˍɎ˱՟ͮڂȻɟ ͮǵ˪̵ɟ̿ɟɎڂ΢ʡͮʎڂɿ̿́˪ڂͮʎɟڂ́ͽͮ͝ʡɎɟձ Ėɟͮ՟͝ڂˍ́́˅ڂǵʄǵʡ˱ڂǵͮڂ́ͽ̿ڂɂʎɟɂ˅́ͽͮڂ˪ɟͮʎ́Ɏմڂ΢ɟ՟̿ɟڂ˱́ͮڂǵˍˍ́΢ɟɎڂͮ́ڂɂ́˱ͮʡ˱ͽɟڂʡɿڂǵ ɂǵ̿ͮڂʡ͝ڂɟ˪̵ͮΰձڂÄ˱ͮ͝ɟǵɎڂ́ɿڂ̻ͽɟ̿ΰʡ˱ʄڂ̵̿́ʽɟɂͮʡ́˱͝ڂͮ́ڂɎɟͮɟ̿˪ʡ˱ɟڂ΢ʎɟͮʎɟ̿ڂ́ͽ̿ Ȼͽ͝ʡ˱ɟ͝͝ڂ̿ͽˍɟ͝ڂǵ̿ɟڂΞǵˍʡɎհڂ΢ɟڂɂǵ˱ڂˍ́́˅ڂǵͮڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ձڂ^Ξɟ̿ΰڂͮʡ˪ɟ ǵ˱ڂʡͮɟ˪ڂʄɟͮ͝ڂǵɎɎɟɎհڂ΢ɟ՟ˍˍڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂʡͮڂʡ˱ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂ^Ξɟ̿ΰڂͮʡ˪ɟ ́˱ɟڂʄɟͮ͝ڂ̿ɟ˪́ΞɟɎհڂ΢ɟ՟ˍˍڂɎ́ڂͮʎɟڂ͝ǵ˪ɟձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԅԅ Ɨ̿ǵɂ˅ʡ˱ʄڂ͝ͽɂʎڂɂʎǵ˱ʄɟ͝ڂͮ́ڂȻͽʡˍɎڂʡͮ͝ڂʡ˱ͮɟ̿˱ǵˍڂͮ͝ǵͮɟڂʡ͝ڂɎ́˱ɟڂʡ˱ڂ͝ɟ̵ǵ̿ǵͮɟ ̵̿́ͮɟɂͮɟɎڂ˪ɟͮʎ́Ɏ͝ڂ́˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂǓ́ͽڂɎ́˱՟ͮڂ˱ɟɟɎڂͮ́ڂʎǵ˱ɎˍɟڂɟΞɟ̿ΰ ɟΞɟ˱ͮڂʡɿڂʡͮ՟͝ڂ˱́ͮڂ˱ɟɂɟ͝͝ǵ̿ΰհڂǵ˱Ɏڂΰ́ͽڂʎǵΞɟڂͮʎɟڂɿˍɟΫʡȻʡˍʡͮΰڂͮ́ڂ˪ǵ˅ɟڂɂʎǵ˱ʄɟ͝ڂͮ́ ǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂʡ˱ͮɟ̿˱ǵˍڂͮ͝ǵͮɟڂ΢ʎɟ˱ɟΞɟ̿ڂΰ́ͽڂ΢ǵ˱ͮմڂ˱́ͮʎʡ˱ʄڂʡ͝ ̵ɟ̿͝ʡͮ͝ɟɎհڂ́͝ڂΰ́ͽڂɎ́˱՟ͮڂʎǵΞɟڂͮ́ڂ΢́̿̿ΰڂǵȻ́ͽͮڂɎǵͮǵڂ˪ʡʄ̿ǵͮʡ́˱͝ձڂĖɟͮ՟͝ڂʡ˪ǵʄʡ˱ɟ ͮ΢́ڂ˪́̿ɟڂ˪ɟͮʎ́Ɏ͝ڂ́˱ڂ́ͽ̿ڂ մڂ ڂǵ˱Ɏڂ մ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԅԆ Ɨʎɟ͝ɟڂͮ΢́ڂ˪ɟͮʎ́Ɏ͝ڂ̿ɟɂ́̿ɎڂͮʎɟڂɟΞɟ˱ͮ͝հڂȻͽͮڂͮʎɟΰڂɎ́˱՟ͮڂǵ̵̵ˍΰڂͮ́ڂǵ˱ΰڂͮ͝ǵͮɟձ żɟ˪ɟ˪Ȼɟ̿ڂͮʎǵͮڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ڂ̿ɟȻͽʡˍͮڂɿ̿́˪ڂ͝ɂ̿ǵͮɂʎڂɟΞɟ̿ΰڂͮʡ˪ɟڂʡͮ՟͝ ̿ɟͮ̿ʡɟΞɟɎհڂ́͝ڂ΢ɟڂ˪ͽͮ͝ڂ̵͝ˍʡͮڂգ̿ɟɂ́̿Ɏʡ˱ʄڂɟΞɟ˱ͮ͝դڂǵ˱Ɏڂգ˪ǵ˱ǵʄʡ˱ʄڂͮ͝ǵͮɟդձڂǆʎɟ˱ ̿ɟ̵ˍǵΰʡ˱ʄڂɟΞɟ˱ͮ͝հڂ́˱ˍΰڂͮʎɟڂͮ͝ǵͮɟՈ̿ɟˍǵͮɟɎڂ˪ɟͮʎ́Ɏ͝ڂ͝ʎ́ͽˍɎڂȻɟڂɂǵˍˍɟɎհڂ˱́ͮڂͮʎɟ ́̿ʡʄʡ˱ǵˍڂɟΞɟ˱ͮڂ̿ɟɂ́̿Ɏʡ˱ʄձ Ɨʎɟ͝ɟڂˍʡͮ͝ɟ˱ɟ̿ڂ˪ɟͮʎ́Ɏ͝ڂǵ̿ɟڂɟΫǵɂͮˍΰڂ΢ʎǵͮڂΰ́ͽ՟ɎڂɟΫ̵ɟɂͮڂͮʎɟ˪ڂͮ́ڂȻɟհڂʽͽͮ͝ ˍʡ˅ɟڂ΢ʡͮʎڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝մ Ä˱ڂ́ͽ̿ڂɂǵ͝ɟհڂ΢ɟڂ́˱ˍΰڂ˱ɟɟɎڂͮ́ڂ˅˱́΢ڂ΢ʎɟͮʎɟ̿ڂǵڂɂǵ̿ͮڂʡ͝ڂɟ˪̵ͮΰڂ́̿ڂ˱́ͮձ Čɟɟ̵ʡ˱ʄڂͮ̿ǵɂ˅ڂ́ɿڂǵɎɎɟɎڂʡͮɟ˪͝ڂΞʡǵڂǵڂ͝ʡ˪̵ˍɟڂǵ̿̿ǵΰڂɎ́ɟ͝ڂͮʎɟڂʽ́Ȼձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԅԇ Ėɟͮ՟͝ڂʄ́ڂȻǵɂ˅ڂͮ́ڂ́ͽ̿ڂ ڂ˪ɟͮʎ́Ɏڂ˱́΢ձڂ ɟ̿ɟڂ΢ɟڂɂǵ˱ڂɎ́ڂǵڂɂʎɟɂ˅ڂ́˱ ΢ʎɟͮʎɟ̿ڂͮʎɟڂɂǵ̿ͮڂʡ͝ڂɟ˪̵ͮΰڂ́̿ڂ˱́ͮմ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԅԉ ˱Ɏڂˍɟͮ՟͝ڂ˱́ͮڂɿ́̿ʄɟͮڂͮ́ڂɂʎɟɂ˅ڂ΢ʎɟͮʎɟ̿ڂǵڂɂǵ̿ͮڂʡͮɟ˪ڂǵɂͮͽǵˍˍΰڂɟΫʡͮ͝͝ڂȻɟɿ́̿ɟ ̿ɟ˪́Ξʡ˱ʄڂʡͮڂͮ́́ڂԲ΢ɟڂ͝˅ʡ̵̵ɟɎڂ́Ξɟ̿ڂͮʎǵͮڂ̵ǵ̿ͮڂǵͮڂɿʡ̿ͮ͝ڂȻɟɂǵͽ͝ɟڂ΢ɟڂɎʡɎ˱՟ͮڂʎǵΞɟ ́ͽ̿ڂˍ́ɂǵˍڂͮ͝ǵͮɟڂΰɟͮԳմ ĩ́ͮɟڂʎ́΢ڂ΢ɟڂͮʎ̿́΢ڂɟΫɂɟ̵ͮʡ́˱͝ڂɿ̿́˪ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂͮ́ڂʡ˱Ɏʡɂǵͮɟ ́͝˪ɟͮʎʡ˱ʄڂʡ͝ڂ΢̿́˱ʄձڂÄͮڂʡ͝˱՟ͮڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂͮǵ͝˅ڂͮ́ڂɎɟͮɟ̿˪ʡ˱ɟڂʎ́΢ڂǵ˱ ʡ˱ΞǵˍʡɎڂ̵́ɟ̿ǵͮʡ́˱ڂʡ͝ڂʎǵ˱ɎˍɟɎձڂÄͮڂ͝ʎ́ͽˍɎڂ́˱ˍΰڂ͝ʡʄ˱ʡɿΰڂͮʎǵͮڂ́͝˪ɟͮʎʡ˱ʄڂʡ͝ ΢̿́˱ʄձڂƗʎɟڂɎɟΞɟˍ̵́ɟ̿ڂ͝ʎ́ͽˍɎڂʎǵ˱Ɏˍɟڂͮʎɟ͝ɟڂɟΫɂɟ̵ͮʡ́˱͝ڂ́˱ڂǵ˱́ͮʎɟ̿ڂˍɟΞɟˍձ Ä˱ڂ́͝˪ɟڂɂǵ͝ɟ͝հڂɟΫɂɟ̵ͮʡ́˱͝ڂǵ̿ɟڂ˪ɟ̿ɟˍΰڂͮʎɟ̿ɟڂͮ́ڂ̵̿ɟΞɟ˱ͮڂǵڂͮ̿ͽˍΰڂʡ˱ΞǵˍʡɎ ̵́ɟ̿ǵͮʡ́˱ڂɿ̿́˪ڂʎǵ̵̵ɟ˱ʡ˱ʄհڂ΢ʎʡɂʎڂ́˱ˍΰڂ΢́ͽˍɎڂ́ɂɂͽ̿ڂʡɿڂͮʎɟڂɎɟΞɟˍ̵́ɟ̿ڂ˪ǵɎɟ ǵڂ˪ʡͮ͝ǵ˅ɟڂɎͽ̿ʡ˱ʄڂɂ́Ɏʡ˱ʄձڂƗʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂɟΫɂɟ̵ͮʡ́˱͝ڂǵ̿ɟڂɿʡ˱ɟڂͮ́ڂʎǵ̿ɎՈɂ̿ǵ͝ʎ ͝ʡ˱ɂɟڂͮʎɟΰڂ͝ʎ́ͽˍɎڂȻɟڂ̵̵̿́ɟ̿ˍΰڂʎǵ˱ɎˍɟɎڂȻɟɿ́̿ɟڂɎɟ̵ˍ́ΰʡ˱ʄձڂǓ́ͽڂɂǵ˱ڂͮʎʡ˱˅ڂ́ɿ ͮʎ́͝ɟڂɟΫɂɟ̵ͮʡ́˱͝ڂǵ͝ڂǵڂˍǵͮ͝ڂˍʡ˱ɟڂ́ɿڂɎɟɿɟ˱ɂɟڂǵʄǵʡ˱ͮ͝ڂ́ͽ̿͝ɟˍΞɟ͝հڂ΢ʎɟ˱ڂ΢ɟ ˱ɟɟɎڂͮ́ڂɂ́˪ɟڂȻǵɂ˅ڂͮ́ڂǵڂɂ́ɎɟȻǵ͝ɟڂ˪́˱ͮʎ͝հڂ˪ǵΰȻɟڂɟΞɟ˱ڂΰɟǵ̿͝ڂǵɿͮɟ̿ڂ΢ɟ ́̿ʡʄʡ˱ǵˍˍΰڂ΢́̿˅ɟɎڂʡ˱ڂʡͮձڂÄͮ՟͝ڂ̵ˍǵͽ͝ʡȻˍɟڂͮʎǵͮڂ΢ɟڂɿ́̿ʄɟͮڂ́͝˪ɟڂʡ˱ͮ̿ʡɂǵͮɟڂɎɟͮǵʡˍ͝ڂ́ɿ ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂ́Ξɟ̿ڂͮʡ˪ɟհڂǵ˱Ɏڂʡͮ՟͝ڂʄ́́Ɏڂͮ́ڂ˅˱́΢ڂͮʎɟ̿ɟ՟͝ڂǵڂ͝ǵɿɟͮΰڂ˱ɟͮڂʡ˱ڂ̵ˍǵɂɟձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԅԊ ľͮʎɟ̿ڂɟΫɂɟ̵ͮʡ́˱͝ڂʎǵΞɟڂΞǵˍʡɎڂɿɟɟɎȻǵɂ˅ڂɿ́̿ڂͮʎɟڂͽ͝ɟ̿հڂͮʎ́ͽʄʎձڂ́̿ڂɟΫǵ˪̵ˍɟհڂǵ ɂǵ̿ͮڂͮʎǵͮڂɂǵ˱˱́ͮڂȻɟڂɂʎɟɂ˅ɟɎڂ́ͽͮڂȻɟɂǵͽ͝ɟڂʡͮ՟͝ڂɟ˪̵ͮΰհڂ͝ʎ́ͽˍɎڂȻɟ ɂ́˪˪ͽ˱ʡɂǵͮɟɎڂͮ́ڂͮʎɟڂͽ͝ɟ̿ձڂH́˱ͮ̿́ˍˍɟ̿͝ڂɂǵ˱ڂɂǵͮɂʎڂͮʎ́͝ɟڂɟΫɂɟ̵ͮʡ́˱͝հڂǵ˱Ɏ ǵɎɎհڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂΞǵˍʡɎǵͮʡ́˱ڂɟ̿̿́̿͝ڂ́̿ڂɿˍǵ͝ʎڂ˪ɟ͝͝ǵʄɟ͝ڂͮ́ڂʄɟͮڂͮʎɟڂɿɟɟɎȻǵɂ˅ Ȼǵɂ˅ڂͮ́ڂͮʎɟڂͽ͝ɟ̿ձڂǆʎǵͮ՟͝ڂ˪́ͮ͝ڂʡ˪̵́̿ͮǵ˱ͮڂʡ͝ڂͮʎǵͮڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ ɎɟͮɟɂͮɟɎڂͮʎɟڂ̵̿́Ȼˍɟ˪ڂǵ˱ɎڂɎʡɎ˱՟ͮڂʎǵΞɟڂͮ́ڂ΢́̿̿ΰڂǵȻ́ͽͮڂʎ́΢ڂͮ́ڂʎǵ˱Ɏˍɟڂʡͮձ Ä˱ڂɟ͝͝ɟ˱ɂɟհڂ΢ɟڂɂǵ˱ڂͮʎʡ˱˅ڂ́ɿڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ͝ڂǵڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟմڂʡͮ ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂͮ͝ǵͮɟڂʡ˱ͮɟ̿˱ǵˍˍΰհڂǵ˱Ɏڂɂǵ˱ڂ˪ǵ˅ɟڂɎɟɂʡ͝ʡ́˱͝ڂȻǵ͝ɟɎڂ́˱ڂͮʎǵͮ ͮ͝ǵͮɟհڂ͝ͽɂʎڂǵ͝ڂ΢ʎɟͮʎɟ̿ڂǵ˱ڂɟΫɂɟ̵ͮʡ́˱ڂʡ͝ڂͮʎ̿́΢˱ڂ́̿ڂ΢ʎɟͮʎɟ̿ڂǵ˱ڂɟΞɟ˱ͮڂʡ͝ ̿ɟɂ́̿ɎɟɎձڂǆʎɟ˱ɟΞɟ̿ڂ΢ɟڂ̿ɟͮ̿ʡɟΞɟڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂʡͮ͝ڂͮ͝ǵͮɟڂʡ͝ڂ̿ɟͮ́̿͝ɟɎ Ȼǵ͝ɟɎڂ́˱ڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ڂɟΞɟ˱ͮ͝ձڂƗʎʡ͝ڂʡ͝ڂǵˍ́͝ڂɂǵˍˍɟɎڂ̿ɟɂ́˱ͮ͝ʡͮͽͮʡ́˱հڂ΢ʎʡɂʎ ɂ́ͽˍɎڂȻɟڂɂ́˱͝ʡɎɟ̿ɟɎڂǵ͝ڂգ̿ɟȻͽʡˍɎʡ˱ʄդձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԅԋ Äڂ˪ɟ˱ͮʡ́˱ɟɎڂͮʎǵͮڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂƣƣÄSڂʡ͝ڂǵͽͮ́˪ǵͮʡɂǵˍˍΰڂǵɎɎɟɎڂͮ́ڂʡͮ͝ ̿ɟɂ́̿ɎɟɎڂɟΞɟ˱ͮ͝ձڂĖɟͮ՟͝ڂ̿ɟͮͽ̿˱ڂͮ́ڂ́ͽ̿ڂ ڂǵ˱Ɏڂ͝ɟɟڂʎ́΢ڂ΢ɟڂɂǵ˱ ǵɂɂɟ͝͝ڂʡͮմ ^Ξɟ̿ΰڂɟΞɟ˱ͮڂͮʎǵͮ՟͝ڂ̿ɟɂ́̿ɎɟɎڂ΢ʡͮʎʡ˱ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ΢ʡˍˍڂʎǵΞɟڂͮʎʡ͝ ڂ˪ɟͮʎ́Ɏձڂǆʎʡˍɟڂʡͮ՟͝ڂǵڂʎǵ˱Ɏΰڂ͝ʎ́̿ͮʎǵ˱Ɏհڂʡͮڂ́͝˪ɟͮʡ˪ɟ͝ ˪ʡʄʎͮڂȻɟɂ́˪ɟڂɎʡɿɿʡɂͽˍͮڂͮ́ڂ˅˱́΢ڂ΢ʎɟ̿ɟڂǵڂ̵͝ɟɂʡɿʡɂڂɟΞɟ˱ͮڂ΢ǵ͝ڂ̿ɟɂ́̿ɎɟɎڂǵ˱Ɏ ͮʎͽ͝ڂ΢ʎǵͮڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡͮ՟͝ڂˍʡ˱˅ɟɎڂͮ́ձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԅԍ Ŵɟ̿́͝˱ǵˍˍΰհڂÄڂɿʡ˱Ɏڂʡͮڂɟǵ͝ʡɟ̿ڂͮ́ڂɟΫ̵ˍʡɂʡͮˍΰڂͮ́̿͝ɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂƣƣÄSڂ́˱ ͮʎɟڂɟΞɟ˱ͮڂǵ˱ɎڂʄʡΞɟڂʡͮڂǵڂ̵̵̿́ɟ̿ڂ˱ǵ˪ɟհڂˍʡ˅ɟڂ́͝մ Ǔ́ͽڂɂǵ˱ڂɿʡˍˍڂʡ˱ڂͮʎɟڂɂǵ̿ͮڂƣƣÄSڂɿ̿́˪ڂ΢ʡͮʎʡ˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ΢ʎɟ˱ ̿ɟɂ́̿Ɏʡ˱ʄڂͮʎɟڂɟΞɟ˱ͮڂȻΰڂͽ͝ʡ˱ʄڂͮʎɟڂ ڂ˪ɟͮʎ́Ɏձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԅԎ ɟɟˍڂɿ̿ɟɟڂͮ́ڂͽ͝ɟڂ΢ʎǵͮɟΞɟ̿ڂͮ͝ΰˍɟڂɿʡͮ͝ڂΰ́ͽڂǵ˱Ɏڂΰ́ͽ̿ڂͮɟǵ˪ڂͮʎɟڂȻɟͮ͝ձ Ɨʎɟ̿ɟ՟͝ڂ́˱ɟڂ˪́̿ɟڂͮʎʡ˱ʄڂͮ́ڂ˪ɟ˱ͮʡ́˱մڂʎ́΢ڂͮ́ڂͽ͝ɟڂͮʎɟ͝ɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ ɿ̿́˪ڂͮʎɟڂ́ͽͮ͝ʡɎɟձڂÄͮ՟͝ڂǵɂͮͽǵˍˍΰڂ̵̿ɟͮͮΰڂͮ̿͝ǵʡʄʎͮɿ́̿΢ǵ̿Ɏնڂʎɟ̿ɟ՟͝ڂǵ˱ڂɟΫǵ˪̵ˍɟڂ́ɿ ͽ͝ʡ˱ʄڂʡͮڂʡ˱ڂͮʎɟڂ ڂǵɂͮʡ́˱մ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԅԏ ĩ́ͮɟڂͮʎɟڂ ڂ˪ɟͮʎ́Ɏڂ́˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮմڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ ΢ʡˍˍڂʎ́ˍɎڂ́ɿɿڂ́˱ڂͮ́̿͝ʡ˱ʄڂɟΞɟ˱ͮ͝ڂǵ˱ɎڂɎʡ̵͝ǵͮɂʎʡ˱ʄڂͮʎɟ˪ڂͮ́ڂͮʎɟڂ́ͽͮ͝ʡɎɟڂͽ˱ͮʡˍ ڂɂǵˍˍɟɎձڂŴɟ̿͝ʡͮ͝ʡ˱ʄڂ˪ǵ˅ɟ͝ڂ͝ͽ̿ɟڂΰ́ͽ՟̿ɟڂ́˱ˍΰڂͮ́̿͝ʡ˱ʄڂɟΞɟ˱ͮ͝ڂ΢ʎɟ˱ ǵˍˍڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ͽˍɟ͝ڂʎǵΞɟڂȻɟɟ˱ڂɂʎɟɂ˅ɟɎձڂƗǵ˅ɟհڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂǵ˱ڂǵɂͮʡ́˱ڂͮ́ڂǵɎɎ ˪ͽˍͮʡ̵ˍɟڂʡͮɟ˪͝ڂǵͮڂ́˱ɂɟմ Äɿڂ΢ɟڂ΢ɟ̿ɟڂǵɎɎʡ˱ʄڂͮɟ˱ڂ̵̿́Ɏͽɂͮ͝ڂǵ˱Ɏڂͮʎɟ̿ɟڂ΢ǵ͝ڂǵڂ̵̿́Ȼˍɟ˪ڂ΢ʎɟ˱ڂǵɎɎʡ˱ʄڂͮʎɟ ͮʎʡ̿Ɏڂ́˱ɟհڂ΢ɟڂ΢́ͽˍɎ˱՟ͮڂ΢ǵ˱ͮڂ́͝˪ɟڂɟΞɟ˱ͮ͝ڂͮ́ڂʎǵΞɟڂȻɟɟ˱ڂͮ́̿͝ɟɎڂǵ˱Ɏڂ́͝˪ɟ ˱́ͮձڂƗʎǵͮ՟͝ڂͮʎɟڂ͝ǵɿɟͮΰڂ΢ɟڂʄɟͮڂɿ̿́˪ڂͽ͝ʡ˱ʄڂ ձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԅԐ Ɨɟͮ͝ʡ˱ʄڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂɂǵ˱ڂȻɟڂɎ́˱ɟڂ́˱ڂ͝ɟΞɟ̿ǵˍڂˍɟΞɟˍ͝ձڂƉʡ˱ɂɟڂͮʎɟΰڂɂ́˱ͮǵʡ˱ ΰ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱՟͝ڂɂ́̿ɟڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰհڂʡͮ՟͝ڂɂ̿ͽɂʡǵˍڂͮ́ڂͮɟͮ͝ڂͮʎɟ˪ڂ̿ʡʄʎͮձ ʡ̿ͮ͝հڂͮʎɟ̿ɟ՟͝ڂͽ˱ʡͮڂͮɟͮ͝ʡ˱ʄմڂͮɟͮ͝ʡ˱ʄڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂʡ˱ڂʡ́͝ˍǵͮʡ́˱ձڂƗʎɟڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂ̵ǵɂ˅ǵʄɟڂʎǵ͝ڂȻͽʡˍͮՈʡ˱ڂ͝ͽ̵̵́̿ͮڂɿ́̿ڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂͮɟͮ͝͝ڂȻΰڂǵˍˍ́΢ʡ˱ʄ ΰ́ͽڂͮ́ڂɂ̿ɟǵͮɟڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂɿǵ˅ɟձڂƗʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂɿǵ˅ɟ͝ڂǵɎɎڂͽ͝ɟɿͽˍڂͮɟͮ͝ ˪ɟͮʎ́Ɏ͝ڂͮ́ڂɎ́ڂǵ͝͝ɟ̿ͮʡ́˱͝ڂ́˱ڂ̿ɟɂ́̿ɎɟɎڂɟΞɟ˱ͮ͝հڂȻͽͮڂǵˍ́͝ڂ΢́˱՟ͮڂͮ̿ʡʄʄɟ̿ڂǵ˱ΰ ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂˍʡ˅ɟڂ̿ɟǵɂͮ́̿͝ڂ́̿ڂ̵̿́ʽɟɂͮ́̿͝ձ ƗʎɟڂʡɎɟǵڂ́ɿڂ͝ͽɂʎڂͮɟͮ͝͝ڂʡ͝ڂǵ͝ڂɿ́ˍˍ́΢͝մ ͝ɟͮڂͽ̵ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂɿǵ˅ɟڂ΢ʡͮʎڂǵڂ͝ɟͮڂ́ɿڂ̵̿ɟΞʡ́ͽ͝ˍΰڂ̿ɟɂ́̿ɎɟɎ ɟΞɟ˱ͮ͝ն Ɏ́ڂ́͝˪ɟͮʎʡ˱ʄڂ΢ʡͮʎڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮն ǵ͝͝ɟ̿ͮڂͮʎǵͮڂɟʡͮʎɟ̿ڂɟΫɂɟ̵ͮʡ́˱͝ڂ΢ɟ̿ɟڂͮʎ̿́΢˱ڂ́̿ڂ˱ɟ΢ڂɟΞɟ˱ͮ͝ڂ΢ɟ̿ɟ ̿ɟɂ́̿ɎɟɎձ Վ Վ Վ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԅ ɟ̿ɟ՟͝ڂ́˱ɟڂɟΫǵ˪̵ˍɟհڂȻͽͮڂ̿ɟ˪ɟ˪Ȼɟ̿ڂͮ́ڂɂʎɟɂ˅ڂ́ͽͮڂͮʎɟڂͮɟͮ͝ڂ͝ͽʡͮɟڂʡ˱ڂͮʎɟڂ͝ʎ̵́ ̵ǵɂ˅ǵʄɟڂǵ͝ڂ΢ɟˍˍմ ʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂɿǵ˅ɟ͝ڂǵ̿ɟڂǵڂ̵́΢ɟ̿ɿͽˍڂͮ́́ˍڂɿ́̿ڂ΢̿ʡͮʡ˱ʄڂͮɟͮ͝͝հڂ́͝ڂ˪ǵ˅ɟڂ͝ͽ̿ɟڂͮ́ ̿ɟǵɎڂͮʎɟڂɎ́ɂͽ˪ɟ˱ͮǵͮʡ́˱ڂ́ɿڂͮʎɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̵ǵɂ˅ǵʄɟڂ΢ʎɟ˱ڂΰ́ͽ՟̿ɟڂʄ́ʡ˱ʄ ͮ́ڂͽ͝ɟڂͮʎɟ˪ձ


Ԑձڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԆ ĩɟΫͮհڂͮʎɟ̿ɟڂǵ̿ɟڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝͝ڂͮʎǵͮڂɂʎɟɂ˅ڂ΢ʎɟͮʎɟ̿ڂͮʎɟڂɿˍ́΢ڂ΢́̿˅͝ڂǵ͝ڂǵ ΢ʎ́ˍɟձڂÄڂˍʡ˅ɟڂͮ́ڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂǵɂͮʡ́˱͝ڂʡ˱ڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂͮɟͮ͝͝ڂǵ˱Ɏڂǵ͝͝ɟ̿ͮڂͮʎǵͮ ̵̿́ʽɟɂͮʡ́˱͝ڂǵ˱Ɏڂ́ͮʎɟ̿ڂɟΫ̵ɟɂͮɟɎڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂǵ̿ɟڂɂ́̿̿ɟɂͮˍΰڂʎǵ˱ɎˍɟɎձ żɟ˪ɟ˪Ȼɟ̿ڂͮʎǵͮڂΰ́ͽڂɎ́˱՟ͮڂ˱ɟɟɎڂ̿ɟɎͽ˱Ɏǵ˱ͮڂͮɟͮ͝͝ڂȻͽͮڂǵˍ́͝ڂͮʎǵͮڂΰ́ͽ̿ڂǵʡ˪ڂʡ͝ ͮ́ڂɂ́Ξɟ̿ڂǵ͝ڂ˪ͽɂʎڂɂ́Ɏɟڂǵ͝ڂ̵́͝͝ʡȻˍɟձڂǓ́ͽ՟ˍˍڂ˱ɟɟɎڂͮ́ڂȻǵˍǵ˱ɂɟڂͮʎɟڂ˱ͽ˪Ȼɟ̿ڂ́ɿ ͽ˱ʡͮڂͮɟͮ͝͝ڂǵ˱Ɏڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝͝ڂͮʎ̿́ͽʄʎ́ͽͮڂΰ́ͽ̿ڂ̵̿́ʽɟɂͮձڂƣ˱ɿ́̿ͮͽ˱ǵͮɟˍΰհ ͮʎɟ̿ɟ՟͝ڂ˱́ڂɿʡΫɟɎڂɿ́̿˪ͽˍǵڂͮ́ڂɎɟͮɟ̿˪ʡ˱ɟڂ΢ʎɟͮʎɟ̿ڂΰ́ͽڂ˱ɟɟɎڂͮ́ڂ΢̿ʡͮɟڂǵڂͽ˱ʡͮ ͮɟͮ͝հڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝հڂ́̿ڂǵڂɂ́˪Ȼʡ˱ǵͮʡ́˱ڂ́ɿڂȻ́ͮʎձڂǓ́ͽ՟ˍˍڂʎǵΞɟڂͮ́ڂ˪ǵ˅ɟڂͮʎɟ͝ɟ ˅ʡ˱Ɏ͝ڂ́ɿڂɎɟɂʡ͝ʡ́˱͝ڂ́˱ڂǵڂɂǵ͝ɟՈȻΰՈɂǵ͝ɟڂȻǵ͝ʡ͝ձ Äڂɿʡ˱Ɏڂͮʎ́ͽʄʎհڂͮʎǵͮڂǵʡ˪ʡ˱ʄڂɿ́̿ڂǵ͝ڂ˪ͽɂʎڂɂ́Ξɟ̿ǵʄɟڂ΢ʡͮʎڂǵ͝ڂˍʡͮͮˍɟڂǵ͝ڂ̵́͝͝ʡȻˍɟ ́Ξɟ̿ˍǵ̵ڂȻɟͮ΢ɟɟ˱ڂͽ˱ʡͮڂͮɟͮ͝͝ڂǵ˱Ɏڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂͮɟͮ͝͝ڂʡ͝ڂ́ɿͮɟ˱ڂǵڂʄ̿ɟǵͮڂ΢ǵΰڂͮ́ ͮ͝ǵ̿ͮձ


ԆԆԇ ĩ́΢ڂͮʎǵͮڂ΢ɟڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂ́ͽ̿ڂȻǵ͝ʡɂڂȻͽʡˍɎʡ˱ʄ Ȼˍ́ɂ˅͝ڂՌڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝հڂɟΞɟ˱ͮ͝հڂ̵̿́ʽɟɂͮ́̿͝հ ɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝հڂ̿ɟǵɂͮ́̿͝ڂǵ˱Ɏڂǵʄʄ̿ɟʄǵͮɟ ̿́́ͮ͝ڂՌڂʡͮ՟͝ڂͮʡ˪ɟڂͮ́ڂͮ͝ǵ̿ͮڂǵ̵̵ˍΰʡ˱ʄڂͮʎɟ˪ڂͮ́ ̿ɟǵˍՈ΢́̿ˍɎڂɟΫǵ˪̵ˍɟ͝ձڂǓ́ͽڂ˅˱́΢ڂɿ̿́˪ ɟΫ̵ɟ̿ʡɟ˱ɂɟڂͮʎǵͮڂͮʎɟڂ̿ɟǵˍՈ΢́̿ˍɎڂʡ͝ڂǵˍ΢ǵΰ͝ ͝ʡʄ˱ʡɿʡɂǵ˱ͮˍΰڂ˪́̿ɟڂɎʡɿɿʡɂͽˍͮڂͮ́ڂɂ́˪̵̿ɟʎɟ˱Ɏ ɂ́˪̵ǵ̿ɟɎڂͮ́ڂɟΫǵ˪̵ˍɟ͝ڂʡ˱ڂʡ́͝ˍǵͮʡ́˱ձ ǆɟ՟ˍˍڂͮ͝ʡˍˍڂ΢́̿˅ڂ΢ʡͮʎڂ́ͽ̿ڂɟΫǵ˪̵ˍɟڂ̵̿́ʽɟɂͮհڂȻͽͮ ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂǵɎɎ̿ɟ͝͝ڂ̿ɟǵˍՈ΢́̿ˍɎڂ̵̿́Ȼˍɟ˪͝ Ä՟Ξɟڂɟ˱ɂ́ͽ˱ͮɟ̿ɟɎڂʡ˱ڂ̿ɟǵˍՈ΢́̿ˍɎڂ̵̿́ʽɟɂͮ͝ձ Ɨʎʡ͝ڂʡ͝ڂͮʎɟڂ̵ǵ̿ͮڂ΢ʎɟ̿ɟڂΰ́ͽ՟ˍˍڂǵɂͮͽǵˍˍΰڂˍɟǵ̿˱ ΢ʎǵͮڂʡͮڂɿɟɟˍ͝ڂˍʡ˅ɟڂͮ́ڂͽ͝ɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ˱ ̵̿ǵɂͮʡɂɟհڂ́ͽͮ͝ʡɎɟڂ́ɿڂǵڂȻ́́˅ձ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԉ ƣ͝ʡ˱ʄڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂǵ͝ڂͮʎɟڂ̵ˍǵɂɟڂͮ́ڂȻͽ˱ɎˍɟڂȻͽ͝ʡ˱ɟ͝͝ڂˍ́ʄʡɂڂʎǵ͝ڂ˪ǵ˱ΰ Ȼɟ˱ɟɿʡͮ͝հڂȻͽͮڂͮʎɟΰڂǵˍ́͝ڂʎǵΞɟڂͮʎɟڂ̵́ͮɟ˱ͮʡǵˍڂͮ́ڂȻɟɂ́˪ɟڂˍǵ̿ʄɟڂǵ˱Ɏڂɂ́˪̵ˍɟΫձ Sͽ̿ʡ˱ʄڂͮʎɟڂ˱ɟΫͮڂͮ΢́ڂɂʎǵ̵ͮɟ̿͝հڂ΢ɟ՟ˍˍڂɎʡ͝ɂͽ͝͝ڂ΢ǵΰ͝ڂͮ́ڂ̵̿ɟΞɟ˱ͮڂ͝ͽɂʎ ̵̿́Ȼˍɟ˪͝ڂɿ̿́˪ڂʎǵ̵̵ɟ˱ʡ˱ʄڂǵ˱Ɏڂͮ́ڂ˅ɟɟ̵ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂɂ́˱ɂʡ͝ɟڂǵ˱Ɏ ˪ǵʡ˱ͮǵʡ˱ǵȻˍɟձ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԊ ͝ڂ΢ɟ՟ΞɟڂɎʡ͝ɂ́Ξɟ̿ɟɎڂʡ˱ڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ڂɂʎǵ̵ͮɟ̿հڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂǵ̿ɟհڂʡ˱ ɟ͝͝ɟ˱ɂɟհڂǵڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟհڂǵ˱Ɏڂ́˱ɟڂɂ́˪˪́˱ڂʡ͝͝ͽɟڂͮʎǵͮڂɂǵͽ͝ɟ͝ڂǵʄʄ̿ɟʄǵͮɟ ̿́́ͮ͝ڂͮ́ڂʄ̿́΢ڂʡ͝ڂͮ͝ǵͮɟڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮձڂƉ́˪ɟͮʎʡ˱ʄڂͮʎǵͮڂ́ɿͮɟ˱ڂɂ́˪ɟ͝ڂ΢ʡͮʎ ͮ͝ǵͮɟڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮڂʡ͝ڂɂʎɟɂ˅ʡ˱ʄڂ΢ʎɟͮʎɟ̿ڂǵ˱ڂǵɂͮʡ́˱ڂ˪ǵΰڂȻɟڂ̵ɟ̿ɿ́̿˪ɟɎڂʡ˱ ͮʎɟڂɂͽ̿̿ɟ˱ͮڂͮ͝ǵͮɟڂ΢ʎʡɂʎڂʡ͝ڂǵڂɂ́˪˪́˱ڂͽ͝ɟڂɂǵ͝ɟڂʡ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ձڂ́̿ ɟΫǵ˪̵ˍɟհڂΰ́ͽڂ˪ʡʄʎͮڂ΢ǵ˱ͮڂͮ́ڂ˅˱́΢ڂ΢ʎɟͮʎɟ̿ڂǵڂɂǵ̿ͮڂʡ͝ڂɂʎɟɂ˅ɟɎڂ́ͽͮڂ́̿ڂ˱́ͮڂ́̿ ΢ʎɟͮʎɟ̿ڂʡͮڂʡ͝ڂɟ˪̵ͮΰڂ́̿ڂ˱́ͮձڂ^ǵ̿ˍΰڂʡ˱ڂ˪ΰڂ̵̿́ʄ̿ǵ˪˪ʡ˱ʄڂɂǵ̿ɟɟ̿հڂÄڂ́ɿͮɟ˱ڂͽ͝ɟɎ Ȼ́́ˍɟǵ˱͝ڂͮ́ڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂͮʎʡ͝ڂ˅ʡ˱Ɏڂ́ɿڂͮ͝ǵͮɟմ ġǵ˱ǵʄʡ˱ʄڂ͝ͽɂʎڂȻ́́ˍɟǵ˱ڂɿˍǵʄ͝ڂȻɟɂ́˪ɟ͝ڂǵڂȻʡͮڂ́ɿڂǵڂʎǵ͝͝ˍɟձڂ^Ξɟ˱ڂͮʎʡ͝ڂ͝˪ǵˍˍ ɟΫǵ˪̵ˍɟڂǵˍ̿ɟǵɎΰڂǵˍˍ́΢͝ڂɿ́̿ڂԇ֠ԊڂՌڂͮʎǵͮڂʡ͝ڂԆԍڂ̵́͝͝ʡȻʡˍʡͮʡɟ͝ձڂÄ˱ڂǵڂ̿ɟɂɟ˱ͮ ̵̿́ʽɟɂͮڂ́ɿڂ˪ʡ˱ɟհڂ΢ɟڂʡɎɟ˱ͮʡɿʡɟɎڂԎڂ̵́͝͝ʡȻˍɟڂȻ́́ˍɟǵ˱ڂɿˍǵʄ͝ڂʡ˱ڂ́˱ɟڂǵʄʄ̿ɟʄǵͮɟ ̿́́ͮհڂ̿ɟ͝ͽˍͮʡ˱ʄڂʡ˱ڂԆԇԏڂɎʡɿɿɟ̿ɟ˱ͮڂɂ́˪Ȼʡ˱ǵͮʡ́˱͝ձڂġʡ˱Ɏڂΰ́ͽհڂ˱́ͮڂǵˍˍڂԆԇԏ ɂ́˪Ȼʡ˱ǵͮʡ́˱͝ڂ˪ǵɎɟڂ͝ɟ˱͝ɟհڂȻͽͮڂɂǵ˱ڂΰ́ͽڂʡ˪ǵʄʡ˱ɟڂʎǵΞʡ˱ʄڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂǵˍˍڂ́ɿ ͮʎ́͝ɟڂ̵́͝͝ʡȻʡˍʡͮʡɟ͝ڂʡ˱ڂΰ́ͽ̿ڂʎɟǵɎԬ Ǔ́ͽڂɂǵ˱ڂ͝ɟɟڂ΢ʎΰڂʡͮ՟͝ڂȻɟͮ͝ڂͮ́ڂǵΞ́ʡɎڂȻ́́ˍɟǵ˱ڂɿˍǵʄ͝ڂͮ́ڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂͮ͝ǵͮɟհ ɟ̵͝ɟɂʡǵˍˍΰڂʡ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ձڂǆɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɎʡ͝ɂͽ͝͝ڂͮ΢́ڂǵˍͮɟ̿˱ǵͮʡΞɟڂ΢ǵΰ͝ ͮ́ڂɎɟǵˍڂ΢ʡͮʎڂͮ͝ǵͮɟڂǵ˱Ɏڂͮ́ڂǵΞ́ʡɎڂͮʎɟڂ̵̿́Ȼˍɟ˪͝ڂͮʎǵͮڂɂ́˪ɟڂ΢ʡͮʎڂȻ́́ˍɟǵ˱ ɿˍǵʄ͝ձ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԋ Ɨʎɟڂɿʡ̿ͮ͝ڂ́͝ˍͽͮʡ́˱ڂʡ͝ڂͮ́ڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂͮ͝ǵͮɟڂǵ͝ڂǵڂ͝ʡ˱ʄˍɟڂɿʡɟˍɎڂ΢ʡͮʎڂ͝ɟΞɟ̿ǵˍ ̵́͝͝ʡȻˍɟڂΞǵˍͽɟ͝ձڂǓ́ͽڂɂ́ͽˍɎڂͽ͝ɟڂǵڂͮ̿͝ʡ˱ʄڂɿʡɟˍɎڂ́̿ڂǵ˱ڂɟ˱ͽ˪ձڂǆʡͮʎڂɟ˱ͽ˪͝ ǵΞǵʡˍǵȻˍɟڂǵ͝ڂ́ɿڂŴ ŴڂԏձԆհڂÄ՟˪ڂʄ́ʡ˱ʄڂͮ́ڂͽ͝ɟڂͮʎɟ˪ڂʡ˱ڂ́ͽ̿ڂɟΫǵ˪̵ˍɟմ ľͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ΢́ͽˍɎڂˍ́́˅ڂˍʡ˅ɟڂͮʎʡ͝մ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԍ @ΰڂ͝ɟͮͮʡ˱ʄڂǵڂͮ͝ǵͮɟڂʡ˱ڂͮʎɟڂɂ́˱ͮ̿͝ͽɂͮ́̿հڂ΢ɟڂ˪ǵ˅ɟڂ͝ͽ̿ɟڂͮʎʡ͝ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ ǵˍ΢ǵΰ͝ڂʎǵ͝ڂǵڂΞǵˍʡɎڂͮ͝ǵͮɟڂǵ͝ڂ́́͝˱ڂǵ͝ڂʡͮڂɟΫʡͮ͝͝ձڂǆʎɟ˱ɟΞɟ̿ڂɟΞɟ˱ͮ͝ڂǵ̿ɟ ǵ̵̵ˍʡɟɎհڂ΢ɟڂɂǵ˱ڂɂʎǵ˱ʄɟڂͮʎɟڂͮ͝ǵͮɟڂ́ɿڂͮʎʡ͝ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵɂɂ́̿Ɏʡ˱ʄˍΰմ ^Ξɟ̿ΰڂͮʡ˪ɟڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ڂ̿ɟͮ̿ʡɟΞɟɎڂǵ˱Ɏڂʡͮ͝ڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂ̿ɟɂ́˱ͮ͝ʡͮͽͮɟɎհ ́ͽ̿ڂͮ͝ǵͮɟڂ΢ʡˍˍڂȻɟڂǵͽͮ́˪ǵͮʡɂǵˍˍΰڂȻɟڂͽ̵ɎǵͮɟɎڂͮ́ڂͮʎɟڂɂͽ̿̿ɟ˱ͮڂ́˱ɟձ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԎ Ɨʎǵ˱˅͝ڂͮ́ڂͮʎʡ͝ڂͮ͝ǵͮɟڂɿʡɟˍɎհڂ΢ɟڂɂǵ˱ڂ˱́΢ڂ΢̿ʡͮɟڂ͝ʡ˪̵ˍɟڂɂʎɟɂ˅͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿ ˪ʡɂ̿́˪ǵ˱ǵʄʡ˱ʄڂȻ́́ˍɟǵ˱ڂɿˍǵʄ͝մ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԏ ǆʎʡˍɟڂǵڂ͝ʡ˱ʄˍɟڂͮ͝ǵͮɟڂɿʡɟˍɎڂ΢́̿˅͝ڂɿʡ˱ɟڂʡ˱ڂ˪ǵ˱ΰڂ͝ʡͮͽǵͮʡ́˱͝հڂͮʎɟ̿ɟڂǵ̿ɟڂɂǵ͝ɟ͝ ͮʎǵͮڂ̿ɟ̻ͽʡ̿ɟڂǵڂ˪́̿ɟڂɂ́˪̵ˍɟΫڂ́͝ˍͽͮʡ́˱ձڂÄ˪ǵʄʡ˱ɟڂ́ͽ̿ڂɂǵ̿ͮڂʎǵ͝ڂǵڂ̵͝ɟɂʡǵˍڂ˅ʡ˱Ɏ ́ɿڂͮ͝ǵͮɟմڂʡͮڂɂǵ˱ڂȻɟڂˍ́ɂ˅ɟɎڂȻΰڂǵ˱ڂǵɎ˪ʡ˱ڂͽ͝ɟ̿ձڂ@ɟʡ˱ʄڂˍ́ɂ˅ɟɎڂ˪ɟǵ˱͝ڂͮʎǵͮڂ˱́ ʡͮɟ˪͝ڂɂǵ˱ڂȻɟڂǵɎɎɟɎڂ́̿ڂ̿ɟ˪́ΞɟɎڂǵ˱ΰ˪́̿ɟհڂȻͽͮڂͮʎɟڂɂǵ̿ͮڂɂǵ˱ڂͮ͝ʡˍˍڂȻɟ ɂʎɟɂ˅ɟɎڂ́ͽͮձڂÄ˱ڂǵɎɎʡͮʡ́˱հڂʡɿڂǵڂɂǵ̿ͮڂ̵ǵΰ˪ɟ˱ͮڂɿǵʡˍ͝ڂ΢ʎɟ˱ڂʡͮ՟͝ڂˍ́ɂ˅ɟɎհڂʡͮڂ͝ʎ́ͽˍɎ ͮ͝ǵΰڂʡ˱ڂʡͮ͝ڂɿǵʡˍɟɎڂͮ͝ǵͮɟڂ΢ʎɟ̿ɟǵ͝ڂʡͮڂ͝ʎ́ͽˍɎڂͮ̿ǵ˱͝ʡͮʡ́˱ڂȻǵɂ˅ڂͮ́ڂ̵ɟ˱Ɏʡ˱ʄڂʡɿڂͮʎɟ ɂǵ̿ͮڂ΢ǵ͝˱՟ͮڂˍ́ɂ˅ɟɎձ ǆɟڂɂ́ͽˍɎڂ˪́Ɏɟˍڂͮʎʡ͝ڂˍ́ɂ˅ʡ˱ʄڂ˪ɟɂʎǵ˱ʡ͝˪ڂǵ͝ڂǵڂȻ́́ˍɟǵ˱հڂɂ́˪Ȼʡ˱ʡ˱ʄڂͮʎǵͮڂ́˱ɟ ΢ʡͮʎڂ́ͽ̿ڂɟΫʡͮ͝ʡ˱ʄڂͮ͝ǵͮɟڂɿʡɟˍɎڂǵ˱Ɏڂʡͮڂ΢́ͽˍɎڂ̵̿́ȻǵȻˍΰڂ΢́̿˅ڂɿʡ˱ɟڂʡ˱ڂͮʎʡ͝ڂɂǵ͝ɟձ @ͽͮڂɂǵ˱ڂΰ́ͽڂʡ˪ǵʄʡ˱ɟڂǵڂɿɟ΢ڂ˪́̿ɟڂ͝ͽɂʎڂ̿ͽˍɟ͝ڂ̵̵̵́ʡ˱ʄڂͽ̵ԬڂÄɿڂͮʎǵͮ՟͝ڂͮʎɟڂɂǵ͝ɟհ ΰ́ͽ՟ˍˍڂȻɟڂ˱ɟɟɎʡ˱ʄڂǵڂ˪́̿ɟڂ̿́Ȼͽͮ͝ڂ́͝ˍͽͮʡ́˱ڂͮ́ڂ̵̿ɟΞɟ˱ͮڂȻ́́ˍɟǵ˱ڂɿˍǵʄ͝ڂɿ̿́˪ ̵́ˍˍͽͮʡ˱ʄڂΰ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ́˱ɂɟڂ˪́̿ɟձڂƗ́ڂɎ́ڂͮʎʡ͝հڂ΢ɟ՟ˍˍڂͽ͝ɟڂͮʎɟڂͮ͝ǵͮɟ ̵ǵͮͮɟ̿˱ձڂƣ͝ʡ˱ʄڂͮʎɟڂͮ͝ǵͮɟڂ̵ǵͮͮɟ̿˱հڂ΢ɟڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂɟǵɂʎڂͮ͝ǵͮɟڂ΢ʡͮʎڂǵ ɎɟɎʡɂǵͮɟɎڂɂˍǵ͝͝հڂǵ˱Ɏڂɟǵɂʎڂ́ɿڂͮʎ́͝ɟڂɂˍǵ͝͝ɟ͝ڂɂǵ˱ڂ˪́ɎɟˍڂͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ͽˍɟ͝ ͽ˱ʡ̻ͽɟڂͮ́ڂͮʎǵͮڂͮ͝ǵͮɟձ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԆԐ ǆɟ՟ˍˍڂͮ͝ǵ̿ͮڂȻΰڂ˪ǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂ@ΰڂɎ́ʡ˱ʄڂ́͝հڂ΢ɟ՟ˍˍ ʄɟͮڂǵ˱ڂʡɎɟǵڂ́ɿڂ΢ʎǵͮڂ˅ʡ˱Ɏڂ́ɿڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂ́ͽ̿ڂͮ͝ǵͮɟڂɂˍǵ͝͝ɟ͝ڂ͝ʎ́ͽˍɎڂ̵̿́ΞʡɎɟձ Äڂˍʡ˅ɟڂ΢́̿˅ʡ˱ʄڂȻǵɂ˅΢ǵ̿Ɏ͝ڂʡ˱ڂͮʎʡ͝ڂɂǵ͝ɟڂͮ́ڂ̵̿ɟΞɟ˱ͮڂ˪ǵ˅ʡ˱ʄڂͮʎɟڂ́͝ˍͽͮʡ́˱ڂ˪́̿ɟ ɂ́˪̵ˍɟΫڂͮʎǵ˱ڂʡͮڂ˱ɟɟɎ͝ڂͮ́ڂȻɟձڂƉ́ڂɿʡ̿ͮ͝հڂ΢ɟ՟ˍˍڂ΢̿ʡͮɟڂ́͝˪ɟڂɿǵʡˍʡ˱ʄڂɂ́Ɏɟڂʡ˱ڂ́ͽ̿ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏڂǵɿͮɟ̿΢ǵ̿Ɏ͝ڂɿʡΫڂʡͮڂȻΰڂȻͽʡˍɎʡ˱ʄڂ́ͽ̿ڂͮ͝ǵͮɟڂɂˍǵ͝͝ɟ͝ձ Ɨʎɟ̿ɟڂǵ̿ɟڂǵڂɿɟ΢ڂʡ˱ͮɟ̿ɟͮ͝ʡ˱ʄڂͽ͝ɟڂɂǵ͝ɟ͝ڂͮʎǵͮڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ͝ʎ́ͽˍɎ ͝ͽ̵̵́̿ͮմ ˍ́ɂ˅ʡ˱ʄڂǵڂɂǵ̿ͮն Ɏɟͮɟ̿˪ʡ˱ʡ˱ʄڂ΢ʎɟͮʎɟ̿ڂǵɎɎʡ˱ʄڂǵ˱ڂʡͮɟ˪ڂʡ͝ڂǵˍˍ́΢ɟɎڂȻǵ͝ɟɎڂ́˱ڂͮʎɟڂˍ́ɂ˅ڂͮ͝ǵͮɟն ǵ˱Ɏ ɎɟɂʡɎʡ˱ʄڂ΢ʎǵͮڂͮʎɟڂ˱ɟΫͮڂͮ͝ǵͮɟڂ͝ʎ́ͽˍɎڂȻɟڂǵɿͮɟ̿ڂɿǵʡˍʡ˱ʄڂǵڂɂǵ̿ͮհڂǵˍ́͝ڂȻǵ͝ɟɎ ́˱ڂͮʎɟڂˍ́ɂ˅ڂͮ͝ǵͮɟձ ǆɟ՟ˍˍڂˍ́́˅ڂǵͮڂͮʎ́͝ɟڂͮʎ̿ɟɟڂ͝ɂɟ˱ǵ̿ʡ́͝ڂʡ˱ڂʡ́͝ˍǵͮʡ́˱ձڂʡ̿ͮ͝հڂˍɟͮ՟͝ڂ͝ɟͮڂͽ̵ڂ́ͽ̿ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏڂͮǵ˅ɟڂʡͮڂɿ̿́˪ڂͮʎɟ̿ɟմ Վ Վ Վ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԇԅ ǵΞʡ˱ʄڂͮ͝ǵ̿ͮɟɎڂɿ̿́˪ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂʡͮ՟͝ڂɂˍɟǵ̿ڂͮʎǵͮڂ́ͽ̿ڂͮ͝ǵͮɟڂ˱ɟɟɎ͝ڂͮ́ ̵̿́ΞʡɎɟڂǵͮڂˍɟǵͮ͝ڂͮ΢́ڂ˪ɟͮʎ́Ɏ͝մڂ ڂǵ˱Ɏڂ ձڂǆɟ՟̿ɟ ǵͮڂͮʎɟڂ̵́ʡ˱ͮڂ΢ʎɟ̿ɟڂ΢ɟڂɂǵ˱ڂɂ̿ɟǵͮɟڂǵ˱ڂǵȻͮ̿͝ǵɂͮڂ ڂɂˍǵ͝͝մ ĩɟΫͮհڂ΢ɟڂʡ˪̵ˍɟ˪ɟ˱ͮڂͮʎʡ͝ڂɂˍǵ͝͝ڂɿ́̿ڂǵˍˍڂ́ͽ̿ڂͮ͝ǵͮɟ͝հڂɿ́ͽ̿ڂʡ˱ڂͮ́ͮǵˍմ


class Checkeddut extends cartstate 4 public function changesALlowed(): bool 4 return false; + public function nextstate(): cartstate 4 return new Paid(); + + class Paid extends Cartstate 4 public function changesAttowed(): boot { return false; } public function nextState(): Cartstate { return new Paid(); } y


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԇԇ Ɖ́˪ɟڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱͝ڂǵ̿ɟڂͮ̿͝ǵʡʄʎͮɿ́̿΢ǵ̿Ɏմڂǵڂ̵ǵʡɎڂɂǵ̿ͮڂ͝ʎ́ͽˍɎڂ˱ɟΞɟ̿ڂȻɟ ǵˍˍ́΢ɟɎڂͮ́ڂɂʎǵ˱ʄɟڂǵ˱ΰ˪́̿ɟڂǵ˱Ɏڂ˱ɟʡͮʎɟ̿ڂ͝ʎ́ͽˍɎڂǵڂɂʎɟɂ˅ɟɎڂ́ͽͮڂɂǵ̿ͮձڂ@ͽͮڂʡ˱ ͮʎɟڂ̵ɟ˱Ɏʡ˱ʄڂͮ͝ǵͮɟհڂ΢ɟڂ͝ʎ́ͽˍɎڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟڂˍ́ɂ˅ɟɎڂͮ͝ǵͮɟڂǵ͝ڂ΢ɟˍˍն ˍʡ˅ɟ΢ʡ͝ɟհڂͮʎɟڂɿǵʡˍɟɎڂͮ͝ǵͮɟڂ˱ɟɟɎ͝ڂͮ́ڂɎɟͮɟ̿˪ʡ˱ɟڂͮʎɟڂ˱ɟΫͮڂ́˱ɟڂȻǵ͝ɟɎڂ́˱ڂͮʎʡ͝ ˍ́ɂ˅ɟɎڂͮ͝ǵͮɟձ Ėɟͮ՟͝ڂ˪́Ɏɟˍڂͮʎɟڂˍ́ɂ˅ɟɎڂͮ͝ǵͮɟڂ΢ʡͮʎڂǵڂɂˍǵ͝͝ڂǵ͝ڂ΢ɟˍˍڂǵ˱Ɏڂɂǵˍˍڂʡͮ ձڂÄͮڂʎǵ͝ڂͮ΢́ڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱͝մڂ ڂǵ˱Ɏڂ ڂ΢ʡͮʎ ͮʎɟڂ͝ǵ˪ɟڂ˪ɟͮʎ́Ɏ͝ڂǵ͝ڂ մ


class Locked extends CartLockstate 4 public function changesALlowed(): bool 4 return false; + public function nextstate(): cartstate 4 return new Faited(); , > class Unlocked extends CartLockState 4 public function changesAttowed(): boot { return true; } public function nextstate(): Cartstate { return new Pending(: } y


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԇԊ ĩɟΫͮڂ΢ɟڂɂ́˪Ȼʡ˱ɟڂ ڂǵ˱Ɏڂ ڂͮ́ʄɟͮʎɟ̿մڂɟΞɟ̿ΰ ڂ΢ʡˍˍڂʄɟͮڂǵ˱ڂʡ˱ͮɟ̿˱ǵˍڂ ڂǵ͝ڂ΢ɟˍˍմ Ś˱՟ͮڂɿ́̿ʄɟͮڂͮ́ڂɂʎǵ˱ʄɟڂǵˍˍڂɟΫʡͮ͝ʡ˱ʄڂ ڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱͝ڂǵ͝ڂ΢ɟˍˍ Ȼɟɂǵͽ͝ɟڂ΢ɟڂ˱́΢ڂ˱ɟɟɎڂͮ́ڂ̵ǵ͝͝ڂͮʎɟڂˍ́ɂ˅ڂͮ͝ǵͮɟڂ΢ʎɟ˱ɟΞɟ̿ڂɂ̿ɟǵͮʡ˱ʄڂǵڂ˱ɟ΢ ɂǵ̿ͮڂͮ͝ǵͮɟձ ʡ˱ǵˍˍΰհڂ΢ɟڂɂǵ˱ڂͽ͝ɟڂͮʎɟڂˍ́ɂ˅ڂͮ͝ǵͮɟڂͮ́ڂɎɟͮɟ̿˪ʡ˱ɟڂ΢ʎǵͮڂ͝ʎ́ͽˍɎڂʎǵ̵̵ɟ˱ڂʡ˱ ڂǵ˱Ɏڂ մ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԇԋ ǆɟ՟̿ɟڂ˱́ͮڂɎ́˱ɟڂΰɟͮհڂͮʎ́ͽʄʎձڂĖɟͮ՟͝ڂʄ́ڂȻǵɂ˅ڂͮ́ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮ́ڂʄˍͽɟ ɟΞɟ̿ΰͮʎʡ˱ʄڂͮ́ʄɟͮʎɟ̿մ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ԇԇԍ ľͽ̿ڂʡ˱ʡͮʡǵˍڂͮ͝ǵͮɟڂ΢ʡˍˍڂȻɟڂ ڂǵ˱Ɏڂ ձڂǆʎɟ˱ɟΞɟ̿ڂ΢ɟڂǵ̵̵ˍΰڂͮʎɟ ڂɟΞɟ˱ͮհڂ΢ɟڂͽ̵Ɏǵͮɟڂͮʎɟڂɂͽ̿̿ɟ˱ͮڂͮ͝ǵͮɟڂǵ˱Ɏڂɂʎǵ˱ʄɟڂʡͮ͝ڂˍ́ɂ˅ڂͮ͝ǵͮɟ ͮ́ڂ ձڂÄ˱ڂ́̿Ɏɟ̿ڂͮ́ڂɎ́ڂ́͝հڂ΢ɟ՟ΞɟڂǵɎɎɟɎڂ́˱ɟڂ˪́̿ɟڂ˪ɟͮʎ́Ɏڂͮ́ڂ ǵ͝ڂǵڂ΢ǵΰڂͮ́ڂͮ́ʄʄˍɟڂͮʎɟڂˍ́ɂ˅ɟɎڂͮ͝ǵͮɟմ Ɨʎɟڂͮ͝ǵͮɟڂɿˍ́΢ڂʡ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂʡ͝ڂ́˱ɟڂ́ɿڂͮʎɟڂ˪́ͮ͝ڂɂ̿ͽɂʡǵˍڂ̵ǵ̿ͮ͝ڂ́ɿڂΰ́ͽ̿ ǵ̵̵ˍʡɂǵͮʡ́˱ڂǵ˱Ɏڂ͝ʎ́ͽˍɎڂȻɟڂͮɟͮ͝ɟɎڂͮʎ́̿́ͽʄʎˍΰձڂǆʎɟͮʎɟ̿ڂ΢ɟڂͽ͝ɟڂͮ͝ǵͮɟ ɟ˱ͽ˪͝ڂ́̿ڂǵ̵̵ˍΰڂͮʎɟڂͮ͝ǵͮɟڂ̵ǵͮͮɟ̿˱հڂʡͮ՟͝ڂͮ͝ʡˍˍڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮʎǵͮڂ̿ɟ̻ͽʡ̿ɟ͝ ˪́ͮ͝ڂͮɟͮ͝ʡ˱ʄնڂʡ˪̵ˍɟ˪ɟ˱ͮʡ˱ʄڂͮ͝ǵͮɟ͝ڂʡ͝ڂ˪ɟ̿ɟˍΰڂǵڂ͝˪ǵˍˍڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂɎɟͮǵʡˍձ Ɖ́ڂɟʡͮʎɟ̿ڂ΢ǵΰհڂΰ́ͽ՟Ɏڂ΢̿ʡͮɟڂ˱́̿˪ǵˍڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮɟͮ͝͝ڂˍʡ˅ɟڂ΢ɟ՟Ξɟڂ͝ɟɟ˱ Ȼɟɿ́̿ɟնڂǵ˱Ɏڂͮɟͮ͝ڂ΢ʎʡɂʎڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮ̿ʡʄʄɟ̿ɟɎڂǵ˱Ɏڂ΢ʎʡɂʎڂ˱́ͮհڂȻǵ͝ɟɎڂ́˱ڂͮʎɟ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂͮ͝ǵͮɟձ Ǔ́ͽڂɂǵ˱ڂʡ˪ǵʄʡ˱ɟڂʎ́΢ڂͮʎʡ͝ڂʡ˱Ɏʡ̿ɟɂͮڂǵ̵̵̿́ǵɂʎڂͮ́ڂͮɟͮ͝ʡ˱ʄڂͮ͝ǵͮɟ͝ڂʡ͝˱՟ͮڂǵˍ΢ǵΰ͝ ʡɎɟǵˍձڂǆɟ՟ˍˍڂɂ́˪ɟڂȻǵɂ˅ڂͮ́ڂͮ͝ǵͮɟ͝ڂʡ˱ڂͮʎɟڂɂʎǵ̵ͮɟ̿ڂǵɿͮɟ̿ڂͮʎɟڂ˱ɟΫͮڂ́˱ɟڂǵ˱Ɏ Ɏʡ͝ɂͽ͝͝ڂʎ́΢ڂͮ́ڂ˪́Ɏɟˍڂǵ˱Ɏڂͮɟͮ͝ڂɎɟɎʡɂǵͮɟɎڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟ͝ձڂ@ͽͮڂ΢ɟڂ˱ɟɟɎڂͮ́ ɂ́Ξɟ̿ڂǵ˱́ͮʎɟ̿ڂ̵ͮ́ʡɂڂɿʡ̿ͮ͝ڂʡ˱ڂ́̿Ɏɟ̿ڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟ͝ձ


ԆԅձڂƉͮǵͮɟڂġǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ ԆԇԎ Ä˱ڂͮʎɟ͝ɟڂɟΫǵ˪̵ˍɟ͝հڂÄ՟Ξɟڂ́˱ˍΰڂ͝ʎ́΢˱ڂͮʎɟڂ̿ɟˍɟΞǵ˱ͮڂ̵ǵ̿ͮ͝ڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂʎ́΢ ͮ͝ǵͮɟ͝ڂǵ˱Ɏڂͮʎɟڂͮ͝ǵͮɟڂ̵ǵͮͮɟ̿˱ڂǵ̿ɟڂͽ͝ɟɎձڂÄɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂ͝ɟɟڂͮʎɟڂɿͽˍˍڂ̵ʡɂͮͽ̿ɟհ ˪ǵ˅ɟڂ͝ͽ̿ɟڂͮ́ڂɂʎɟɂ˅ڂ́ͽͮڂͮʎɟڂɎɟ˪́ڂǵ̵̵ˍʡɂǵͮʡ́˱ձ ǆʎɟͮʎɟ̿ڂΰ́ͽڂͽ͝ɟڂ͝ʡ˪̵ˍɟڂɟ˱ͽ˪Ոˍʡ˅ɟڂͮ͝ǵͮͽ͝ɟ͝ڂ́̿ڂͮ͝ǵͮɟڂɂˍǵ͝͝ɟ͝ڂʡ͝ڂͽ̵ڂͮ́ڂΰ́ͽհ Ȼ́ͮʎڂʎǵΞɟڂͮʎɟʡ̿ڂ́΢˱ڂͽ̵ڂ́̿ڂɎ́΢˱͝ʡɎɟ͝ձڂÄ՟ɎڂɎɟɿʡ˱ʡͮɟˍΰڂ̿ɟɂ́˪˪ɟ˱Ɏڂͮ͝ǵ̿ͮʡ˱ʄ ΢ʡͮʎڂͮʎɟڂ͝ʡ˪̵ˍɟ̿ڂǵ̵̵̿́ǵɂʎڂǵ˱Ɏڂͽ͝ɟڂǵ˱ڂɟ˱ͽ˪ڂͮ͝ǵͮɟڂǵ˱Ɏڂ̿ɟɿǵɂͮ́̿ڂ΢ʎɟ˱ ˱ɟɟɎɟɎձ Ä˱ڂͮʎɟڂ˱ɟΫͮڂɂʎǵ̵ͮɟ̿հڂ΢ɟ՟ˍˍڂɂ́˱ͮʡ˱ͽɟڂͮ́ڂɟΫ̵ˍ́̿ɟڂʎ́΢ڂ΢ɟڂɂǵ˱ڂ͝ʡ˪̵ˍʡɿΰڂɂ́˪̵ˍɟΫ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂȻΰڂ̵͝ˍʡͮͮʡ˱ʄڂͮʎɟ˪ڂʡ˱ͮ́ڂ͝ɟΞɟ̿ǵˍڂ̵ǵ̿ͮ͝ձ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ԇԇԏ Ɨʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂ΢ʡˍˍڂɿ́ɂͽ͝ڂ́˱ڂ̵͝ˍʡͮͮʡ˱ʄڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ˱ͮ́ڂ͝ɟΞɟ̿ǵˍڂ͝˪ǵˍˍɟ̿ ̵ʡɟɂɟ͝ձڂͮڂǵˍˍڂͮʡ˪ɟ͝հڂ΢ɟ՟ˍˍڂ̿ɟ̵͝ɟɂͮڂͮʎɟڂ̿ͽˍɟڂͮ́ڂ́˱ˍΰڂʎǵΞɟڂ́˱ɟڂɟ˱ͮ̿ΰڂ̵́ʡ˱ͮڂʡ˱ͮ́ ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂՌڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂՌڂȻͽͮڂ΢ɟ՟ˍˍڂǵˍˍ́΢ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂͮ́ڂȻɟ ̵͝ˍʡͮڂʡ˱ͮɟ̿˱ǵˍˍΰڂʡ˱ͮ́ڂɎʡɿɿɟ̿ɟ˱ͮڂ̵ǵ̿ͮ͝ձڂƗʎ́͝ɟڂ̵ǵ̿ͮ͝ڂǵ̿ɟڂɂǵˍˍɟɎڂǵʄʄ̿ɟʄǵͮɟ ɟ˱ͮʡͮʡɟ͝ڂ́̿ڂǵʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍ͝ձڂŴˍɟǵ͝ɟڂ˱́ͮɟڂͮʎǵͮհڂʡ˱ڂͮʎɟڂˍǵͮɟͮ͝ڂΞɟ̿͝ʡ́˱ڂ́ɿ ͮʎɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̵ǵɂ˅ǵʄɟհڂ΢ɟ՟ΞɟڂɎɟɂʡɎɟɎڂͮ́ڂͽ͝ɟڂͮʎɟڂ˱ǵ˪ɟڂգǵʄʄ̿ɟʄǵͮɟ ̵ǵ̿ͮʡǵˍ͝դڂʡ˱ڂ́̿Ɏɟ̿ڂͮ́ڂǵΞ́ʡɎڂɂ́˱ɿͽ͝ʡ́˱ڂ΢ʡͮʎڂɟ˱ͮʡͮʡɟ͝ڂʡ˱ڂSSSձ Ɖ́́˱ɟ̿ڂ́̿ڂˍǵͮɟ̿հڂΰ́ͽ՟ˍˍڂ˱́ͮʡɂɟڂͮʎǵͮڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂͮ͝ǵ̿ͮڂͮ́ڂʄ̿́΢հڂɟΞɟ˱ ΢ʎɟ˱ڂͮ͝ǵͮɟڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮڂʡ͝ڂ˪́ΞɟɎڂͮ́ڂ͝ɟ̵ǵ̿ǵͮɟڂɂˍǵ͝͝ɟ͝ձڂƗʎɟڂ̿ɟǵˍʡͮΰڂʡ͝ڂͮʎǵͮ ˪ǵ˱ΰڂȻͽ͝ʡ˱ɟ͝͝ڂ̵̿́ɂɟ͝͝ɟ͝ڂǵ̿ɟڂɂ́˪̵ˍɟΫڂǵ˱Ɏڂ̿ɟ̻ͽʡ̿ɟڂͽ͝ڂͮ́ڂ΢̿ʡͮɟڂ˪́̿ɟڂͮʎǵ˱ ǵڂɿɟ΢ڂˍʡ˱ɟ͝ڂ́ɿڂɂ́Ɏɟձڂ^Ξɟ˱ڂ΢ʡͮʎʡ˱ڂͮʎɟڂ͝ǵ˪ɟڂǵʄʄ̿ɟʄǵͮɟڂԲǵڂɂǵ̿ͮڂɿ́̿ڂɟΫǵ˪̵ˍɟԳ ͮʎɟ̿ɟ՟͝ڂǵˍ̿ɟǵɎΰڂͮʎɟڂ̵́ͮɟ˱ͮʡǵˍڂɿ́̿ڂʡͮڂͮ́ڂʄ̿́΢ڂˍǵ̿ʄɟ̿ڂͮʎǵ˱ڂΰ́ͽ՟Ɏڂ΢ǵ˱ͮձ ʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍ͝ڂʎɟˍ̵ڂ́͝ˍΞɟڂͮʎʡ͝ڂ̵̿́Ȼˍɟ˪ڂȻΰڂ˪́Ξʡ˱ʄڂǵ΢ǵΰڂ̵ǵ̿ͮ͝ڂ́ɿڂǵ˱ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮ́ڂɎɟɎʡɂǵͮɟɎڂɂˍǵ͝͝ɟ͝ձڂƉ́ڂ΢ʎǵͮڂɟΫǵɂͮˍΰڂɂǵ˱ڂȻɟڂɟΫͮ̿ǵɂͮɟɎ ǵ΢ǵΰԬڂƗʎɟڂʄ́́Ɏڂ˱ɟ΢͝ڂʡ͝ڂͮʎǵͮڂΰ́ͽڂɂǵ˱ڂǵˍ΢ǵΰ͝ڂ˪ǵ˅ɟڂͮʎɟ͝ɟڂɎɟɂʡ͝ʡ́˱͝ڂˍǵͮɟ̿ ʡ˱ڂͮʎɟڂɎɟΞɟˍ̵́˪ɟ˱ͮڂ̵̿́ɂɟ͝͝ձڂÄͮ՟͝ڂɟΫͮ̿ɟ˪ɟˍΰڂɟǵ͝ΰڂͮ́ڂ̿ɟɿǵɂͮ́̿ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟ ̿́́ͮڂͮ́ڂ̵ǵ̿ͮʡǵˍ͝հڂɟΞɟ˱ڂ΢ʎɟ˱ڂͮʎɟڂ̵̿́ʽɟɂͮڂʡ͝ڂǵˍ̿ɟǵɎΰڂʡ˱ڂ̵̿́Ɏͽɂͮʡ́˱ձ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԇԐ ͝ڂǵ˱ڂɟΫǵ˪̵ˍɟհڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂ˪ǵ˅ɟڂǵڂɎɟɎʡɂǵͮɟɎڂ̵ǵ̿ͮʡǵˍڂɂˍǵ͝͝ڂͮʎǵͮ ˪ǵ˱ǵʄɟ͝ڂɂǵ̿ͮڂʡͮɟ˪͝ձڂÄͮڂ΢́ͽˍɎڂˍ́́˅ڂ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟڂͮʎʡ͝մ Ɨʎɟڂ̵́΢ɟ̿ڂ́ɿڂ̵ǵ̿ͮʡǵˍ͝ڂʡ͝ڂͮʎǵͮڂͮʎɟΰڂ΢́̿˅ڂǵˍ˪́ͮ͝ڂɟΫǵɂͮˍΰڂͮʎɟڂ͝ǵ˪ɟڂ΢ǵΰڂǵ͝ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝մڂͮʎɟΰڂɂǵ˱ڂ̿ɟɂ́̿Ɏڂǵ˱Ɏڂǵ̵̵ˍΰڂɟΞɟ˱ͮ͝ڂǵ˱ɎڂȻͽʡˍɎڂͮʎɟʡ̿ڂʡ˱ͮɟ̿˱ǵˍ ͮ͝ǵͮɟڂɿ̿́˪ڂ̿ɟɂ́˱ͮ͝ʡͮͽͮɟɎڂɟΞɟ˱ͮ͝ձ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ԇԉԅ Ɨʎʡ͝ڂ˪ɟǵ˱͝ڂͮʎǵͮڂ΢ɟڂɂǵ˱ڂ˪́Ξɟڂǵˍˍڂʡͮɟ˪Ո̿ɟˍǵͮɟɎڂɂ́Ɏɟڂɿ̿́˪ڂ́ͽ̿ ڂͮ́ڂ́ͽ̿ڂ˱ɟ΢ˍΰڂɂ̿ɟǵͮɟɎڂ ڂɂˍǵ͝͝մ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԉԆ Ėɟͮ՟͝ڂ˱́ͮɟڂǵڂɿɟ΢ڂͮʎʡ˱ʄ͝մ ڂʡ͝ڂǵΞǵʡˍǵȻˍɟհڂʽͽͮ͝ڂˍʡ˅ɟڂ́˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ն ǵ̵̵ˍΰڂ˪ɟͮʎ́Ɏ͝ڂǵˍ́͝ڂ΢́̿˅ڂʽͽͮ͝ڂˍʡ˅ɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝նڂǵ˱Ɏڂɿʡ˱ǵˍˍΰ ͝ʡ˱ɂɟڂǵڂ̵ǵ̿ͮʡǵˍڂʡ͝ڂˍʡ˱˅ɟɎڂͮ́ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂԲͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ ̵ǵ͝͝ɟɎڂͮ́ڂͮʎɟڂ̵ǵ̿ͮʡǵˍڂ΢ʎɟ˱ڂɂ́˱ͮ̿͝ͽɂͮʡ˱ʄڂʡͮԳհڂʡͮڂɂǵ˱ڂǵɂɂɟ͝͝ڂʡͮ͝ڂƣƣÄSڂͽ͝ʡ˱ʄ ձ Վ Վ Վ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ԇԉԇ ĩɟΫͮڂ΢ɟڂ˱ɟɟɎڂͮ́ڂɂʎǵ˱ʄɟڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂƉʡ˱ɂɟڂʡͮڂʡ͝ڂͮ͝ʡˍˍڂͮʎɟڂɟ˱ͮ̿ΰڂ̵́ʡ˱ͮ ɿ́̿ڂǵˍˍڂɂ́ɎɟڂˍʡΞʡ˱ʄڂ́ͽͮ͝ʡɎɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟհڂ΢ɟ՟ˍˍڂ˱ɟɟɎڂͮ́ڂ̵̿́ΞʡɎɟڂͮʎɟ ڂǵ˱Ɏڂ ڂ˪ɟͮʎ́Ɏ͝ڂ́˱ڂʡͮڂǵ͝ڂ΢ɟˍˍհڂȻͽͮڂͮʎɟΰڂ΢ʡˍˍڂɎ́ ˱́ͮʎʡ˱ʄڂ˪́̿ɟڂͮʎǵ˱ڂͮ́ڂͽ͝ɟڂͮʎɟڂͽ˱Ɏɟ̿ˍΰʡ˱ʄڂ ڂ̵ǵ̿ͮʡǵˍڂʡ˱ͮ͝ɟǵɎմ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ԇԉԉ ʄǵʡ˱հڂˍɟͮ՟͝ڂ˪ǵ˅ɟڂǵڂɿɟ΢ڂ́Ȼ͝ɟ̿Ξǵͮʡ́˱͝մ ͮʎɟڂ ڂΞǵ̿ʡǵȻˍɟڂ˱ɟɟɎ͝ڂͮ́ڂȻɟڂ̵̿́ͮɟɂͮɟɎڂʡ˱ڂ́̿Ɏɟ̿ڂɿ́̿ڂͮʎɟڂ̵ǵɂ˅ǵʄɟ ͮ́ڂȻɟڂǵȻˍɟڂͮ́ڂǵɂɂɟ͝͝ڂʡͮն ɿ́̿ڂͮʎʡ͝ڂɟΫǵ˪̵ˍɟհڂ΢ɟ՟̿ɟڂ˅ɟɟ̵ʡ˱ʄڂͮ͝ǵͮɟڂɂʎɟɂ˅͝ڂʡ˱ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձ Ǔ́ͽ՟̿ɟڂǵˍˍ́΢ɟɎڂͮ́ڂɂ̿ɟǵͮɟڂǵڂɎɟɎʡɂǵͮɟɎڂͮ͝ǵͮɟڂɿ́̿ڂʡ˱ɎʡΞʡɎͽǵˍڂ̵ǵ̿ͮʡǵˍ͝ڂǵ͝ڂ΢ɟˍˍ ʡɿڂ˱ɟɟɎɟɎձ Վ Վ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԉԊ Ɨʎɟڂɿʡ˱ǵˍڂ̵ʡɟɂɟڂ́ɿڂͮʎɟڂ̵ͽφφˍɟڂʡ͝ڂɟΫ̵́͝ʡ˱ʄڂͮ͝ǵͮɟڂȻɟͮ΢ɟɟ˱ڂ̵ǵ̿ͮʡǵˍ͝ڂǵ˱Ɏ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ձڂ͝ڂ΢ɟ՟ΞɟڂɎʡ͝ɂͽ͝͝ɟɎڂȻɟɿ́̿ɟհڂʡͮ՟͝ڂ˱́ͮڂɎɟ͝ʡ̿ǵȻˍɟڂͮ́ڂɟΫ̵́͝ɟ ǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂͮ͝ǵͮɟڂͮ́ڂͮʎɟڂ́ͽͮ͝ʡɎɟհڂȻͽͮڂʡͮ՟͝ڂ̵ɟ̿ɿɟɂͮˍΰڂɿʡ˱ɟڂͮ́ڂͽ͝ɟڂʡͮ ΢ʡͮʎʡ˱ڂʡͮ͝ڂ́΢˱ڂʡ˱ͮɟ̿˱ǵˍڂǵʄʄ̿ɟʄǵͮɟձڂƣ˱ɿ́̿ͮͽ˱ǵͮɟˍΰհڂŴ Ŵڂʎǵ͝ڂ˱́ڂ΢ǵΰڂ́ɿ ɟ˱ɿ́̿ɂʡ˱ʄڂգɿ̿ʡɟ˱Ɏڂɂˍǵ͝͝ɟ͝դڂͮʎǵͮڂɂǵ˱հڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂǵɂɂɟ͝͝ڂ̵̿́ͮɟɂͮɟɎ ̵̵̿́ɟ̿ͮʡɟ͝ڂ́̿ڂ˪ɟͮʎ́Ɏ͝ձڂƗʎǵͮڂ˪ɟǵ˱͝ڂͮʎǵͮڂ΢ɟ՟ˍˍڂ˱ɟɟɎڂͮ́ڂ̵̿́ΞʡɎɟڂ̵ͽȻˍʡɂ ʄɟͮͮɟ̿͝ڂʡ˱ڂ́̿Ɏɟ̿ڂͮ́ڂ̿ɟǵɎڂͮ͝ǵͮɟڂȻɟͮ΢ɟɟ˱ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏڂʡͮ͝ڂ̵ǵ̿ͮʡǵˍ͝ձ ǆɟ՟Ξɟڂǵˍ̿ɟǵɎΰڂǵɎɎɟɎڂ͝ͽɂʎڂǵڂ˪ɟͮʎ́ɎڂɂǵˍˍɟɎڂ ڂ́˱ڂ հڂǵ˱Ɏ ɂǵ˱ڂͽ͝ɟڂʡͮڂʡ˱ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂˍʡ˅ɟڂ́͝մ Äɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂ̵ǵ͝͝ڂͮ͝ǵͮɟڂͮʎɟڂ́ͮʎɟ̿ڂ΢ǵΰڂǵ̿́ͽ˱ɎڂԲɿ̿́˪ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ ͮ́ڂǵڂ̵ǵ̿ͮʡǵˍԳڂΰ́ͽڂɂ́ͽˍɎڂɟʡͮʎɟ̿ڂǵɎɎڂʄɟͮͮɟ̿͝ڂ́˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏ ̿ɟ˪ɟ˪Ȼɟ̿ڂͮ́ڂ́˱ˍΰڂͽ͝ɟڂͮʎɟ˪ڂʡ˱ͮɟ̿˱ǵˍˍΰհڂ́̿ڂΰ́ͽڂɂǵ˱ڂ̵ǵ͝͝ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟ՟͝ ͮ͝ǵͮɟڂͮ́ڂʡͮ͝ڂ̵ǵ̿ͮʡǵˍ͝ڂɟΞɟ̿ΰڂͮʡ˪ɟڂΰ́ͽ՟̿ɟڂɂǵˍˍʡ˱ʄڂ́˱ɟڂ́ɿڂͮʎɟڂ̵ǵ̿ͮʡǵˍڂ˪ɟͮʎ́Ɏ͝ձ Ŵɟ̿́͝˱ǵˍˍΰհڂÄڂ̵̿ɟɿɟ̿ڂͮʎɟڂ͝ɟɂ́˱Ɏڂǵ̵̵̿́ǵɂʎڂ́͝ڂͮʎǵͮڂ΢ɟڂɂǵ˱ڂǵΞ́ʡɎڂ̵ͽȻˍʡɂ ʄɟͮͮɟ̿͝ڂɿ̿́˪ڂȻɟʡ˱ʄڂǵȻͽ͝ɟɎձ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ԇԉԋ Ɖʡ˱ɂɟڂǵʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍ͝ڂǵ̿ɟڂǵ˱ڂʡ˱ͮɟ̿˱ǵˍڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂɎɟͮǵʡˍڂ́ɿڂͮʎɟ ǵʄʄ̿ɟʄǵͮɟհڂΰ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮɟͮ͝͝ڂ΢ʡˍˍڂ˅ɟɟ̵ڂ΢́̿˅ʡ˱ʄڂʽͽͮ͝ڂˍʡ˅ɟڂȻɟɿ́̿ɟձ Ǔ́ͽڂɂǵ˱ڂͮ͝ʡˍˍڂɿǵ˅ɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏڂ́Ȼ͝ɟ̿Ξɟڂ̿ɟɂ́̿ɎɟɎڂɟΞɟ˱ͮ͝ڂˍʡ˅ɟ ΰ́ͽ՟̿ɟڂͽ͝ɟɎڂͮ́ձڂƗʎʡ͝ڂ˪ǵ˅ɟ͝ڂ̿ɟɿǵɂͮ́̿ʡ˱ʄڂͮ́ڂ̵ǵ̿ͮʡǵˍ͝ڂɟΫͮ̿ɟ˪ɟˍΰڂ͝ʡ˪̵ˍɟڂ͝ʡ˱ɂɟ ΰ́ͽڂɎ́˱՟ͮڂ˱ɟɟɎڂͮ́ڂɂʎǵ˱ʄɟڂǵ˱ΰڂͮɟͮ͝͝ձ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ԇԉԍ Äͮ՟͝ڂǵˍ́͝ڂ̵́͝͝ʡȻˍɟڂͮ́ڂͮɟͮ͝ڂ̵ǵ̿ͮʡǵˍ͝ڂʡ˱ڂʡ́͝ˍǵͮʡ́˱ڂȻΰڂͽ͝ʡ˱ʄ ձڂ@ΰڂɎ́ʡ˱ʄڂ́͝հڂΰ́ͽڂɎ́˱՟ͮڂ˱ɟɟɎڂͮ́ڂ΢́̿̿ΰڂǵȻ́ͽͮ ͝ɟͮͮʡ˱ʄڂͽ̵ڂǵڂ̿ɟǵˍڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏڂɂǵ˱ڂͽ͝ɟڂͮʎɟڂ̵ǵ̿ͮʡǵˍڂǵ͝Ոʡ͝ձ ǵ˅ʡ˱ʄڂ̵ǵ̿ͮʡǵˍ͝ڂɂǵ˱ڂȻɟڂͽ͝ɟɿͽˍڂʡɿڂͮʎɟ̿ɟڂǵ̿ɟڂˍ́ͮ͝ڂ́ɿڂˍʡͮͮˍɟڂɎɟͮǵʡˍ͝ڂ΢ʡͮʎʡ˱ڂǵ ̵ǵ̿ͮʡǵˍ՟͝ڂɿˍ́΢ڂͮʎǵͮڂ΢́ͽˍɎڂͮǵ˅ɟڂˍ́ͮ͝ڂ́ɿڂ͝ɟͮͽ̵ڂ΢́̿˅ڂʡɿڂΰ́ͽ՟Ɏڂͮɟͮ͝ڂͮʎɟ˪ڂ́˱ڂͮʎɟ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂˍɟΞɟˍձڂǓ́ͽ՟ˍˍڂͮ͝ʡˍˍڂʎǵΞɟڂͮ́ڂͮɟͮ͝ڂͮʎɟڂɂ́̿̿ɟɂͮڂͽ͝ɟڂ́ɿڂ̵ǵ̿ͮʡǵˍ͝ ɿ̿́˪ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂ̵ɟ̵̿͝ɟɂͮʡΞɟڂͮʎ́ͽʄʎձ


ԆԆձڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԉԎ Ŵǵ̿ͮʡǵˍ͝ڂǵ̿ɟڂǵڂͽ͝ɟɿͽˍڂͮɟɂʎ˱ʡ̻ͽɟڂʡ˱ڂ˅ɟɟ̵ʡ˱ʄڂǵʄʄ̿ɟʄǵͮɟ͝ڂ˪ǵʡ˱ͮǵʡ˱ǵȻˍɟձڂƗʎɟ ΢ǵΰڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂǵ̵̵ˍʡɟɎڂ́˱ڂͮʎɟ˪ڂɂǵ˱ڂ̿ɟɎͽɂɟڂˍ́ͮ͝ڂ́ɿڂȻ́ʡˍɟ̵̿ˍǵͮɟڂɂ́Ɏɟհ ɟ̵͝ɟɂʡǵˍˍΰڂʡɿڂΰ́ͽ՟̿ɟڂͽ͝ʡ˱ʄڂɂ́˪˪ǵ˱Ɏ͝հڂ΢ʎʡɂʎڂ΢ɟ՟ˍˍڂɂ́Ξɟ̿ڂ́́͝˱ձڂżɟ˪ɟ˪Ȼɟ̿ ͮʎǵͮڂΰ́ͽڂ͝ʎ́ͽˍɎ˱՟ͮڂ́Ξɟ̿ɂ́˪̵ˍʡɂǵͮɟڂΰ́ͽ̿ڂɎɟ͝ʡʄ˱ڂͽ̵ɿ̿́˱ͮձڂÄͮ՟͝ڂ͝ͽ̵ɟ̿ڂ͝ʡ˪̵ˍɟڂͮ́ ̿ɟɿǵɂͮ́̿ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮ́ڂ͝ɟΞɟ̿ǵˍڂ̵ǵ̿ͮʡǵˍ͝ڂͮʎ̿́ͽʄʎ́ͽͮڂͮʎɟڂ̵̿́ʽɟɂͮձ @ɟɂǵͽ͝ɟڂ΢ɟڂʎǵΞɟڂ͝ͽɂʎڂǵڂ͝ʡ˪̵ˍɟڂǵ˱ɎڂΞɟ̿͝ǵͮʡˍɟڂ́͝ˍͽͮʡ́˱հڂʡͮڂǵˍˍ́΢͝ڂ́ͽ̿ڂɂ́Ɏɟ ͮ́ڂʄ̿́΢ڂͮ́ʄɟͮʎɟ̿ڂ΢ʡͮʎڂͮʎɟڂ̵̿́ʽɟɂͮڂ́Ξɟ̿ڂͮʡ˪ɟհڂ΢ʎʡˍɟڂ˅ɟɟ̵ʡ˱ʄڂʡͮڂǵˍˍ ˪ǵʡ˱ͮǵʡ˱ǵȻˍɟձ Ėɟͮ՟͝ڂ́˱ɂɟڂ˪́̿ɟڂͮ̿͝ɟ͝͝ڂͮʎǵͮڂ̵ǵ̿ͮʡǵˍ͝ڂǵ̿ɟڂ˱́ͮʎʡ˱ʄڂ˪́̿ɟڂͮʎǵ˱ڂǵڂ΢ǵΰڂ́ɿ ͮ̿͝ͽɂͮͽ̿ʡ˱ʄڂɂ́Ɏɟڂʡ˱ڂ́̿Ɏɟ̿ڂͮ́ڂ˅ɟɟ̵ڂʡͮڂ˪ǵʡ˱ͮǵʡ˱ǵȻˍɟձڂǓ́ͽڂɂ́ͽˍɎڂǵˍ́͝ڂͽ͝ɟ ͮ̿ǵʡͮ͝հڂɟ˱ͮʡͮʡɟ͝ڂǵ˱ɎڂΞǵˍͽɟڂ́Ȼʽɟɂͮ͝ڂ́̿ڂͮ͝ǵ˱Ɏǵˍ́˱ɟڂɂˍǵ͝͝ɟ͝ڂͮ́ڂ˅ɟɟ̵ڂΰ́ͽ̿ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂ͝˪ǵˍˍձڂǆʎǵͮڂÄ՟Ξɟڂɿ́ͽ˱Ɏڂͽ͝ɟɿͽˍڂ΢ʡͮʎڂ̵ǵ̿ͮʡǵˍ͝ڂʡ͝ڂͮʎǵͮڂͮʎɟΰڂǵ̿ɟ ǵˍ́͝ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂȻΰڂɎɟ͝ʡʄ˱հڂ˪ǵ˅ʡ˱ʄڂͮʎɟ˪ڂɟǵ͝ΰڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂʡ˱ڂǵ˱ ɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂɂ́˱ͮɟΫͮձ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ԇԉԏ ǆɟڂ΢ʡˍˍڂȻ̿ʡ˱ʄڂͮʎɟڂ˅˱́΢ˍɟɎʄɟڂ́ɿڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ڂͮ΢́ڂɂʎǵ̵ͮɟ̿͝ڂͮ́ʄɟͮʎɟ̿ڂǵ˱Ɏ ͽ͝ɟڂǵʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍ͝ڂͮ́ڂȻͽʡˍɎڂǵڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟձڂǆʎʡˍɟڂͮʎɟڂͮ͝ǵͮɟڂ̵ǵͮͮɟ̿˱ڂʡ͝ ͽ͝ɟɿͽˍڂʡ˱ڂ˪ǵ˱ΰڂ͝ɂɟ˱ǵ̿ʡ́͝հڂΰ́ͽڂ˪ʡʄʎͮڂ˱́ͮڂˍʡ˅ɟڂʎ́΢ڂʡͮڂ̵̿͝ɟǵɎ͝ڂͮ͝ǵͮɟՈ̿ɟˍǵͮɟɎ ˍ́ʄʡɂڂǵɂ̿́͝͝ڂ͝ɟΞɟ̿ǵˍڂɂˍǵ͝͝ɟ͝ձڂĩ́΢ڂͮʎǵͮڂ΢ɟڂ˅˱́΢ڂʎ́΢ڂ̵ǵ̿ͮʡǵˍ͝ڂ΢́̿˅հڂ΢ɟ ɂǵ˱ڂɂ̿ɟǵͮɟڂ́˱ɟڂɎɟɎʡɂǵͮɟɎڂͮ́ڂ˪ǵ˱ǵʄʡ˱ʄڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟ՟͝ڂͮ͝ǵͮɟڂʡ˱ͮ͝ɟǵɎձ ǆɟڂͮ͝ǵ̿ͮڂȻΰڂ˪ǵ˅ʡ˱ʄڂǵڂ նڂͮʎʡ͝ڂʡ͝ڂǵ˱ڂ̵ǵ̿ͮʡǵˍڂɂˍǵ͝͝մ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԉԐ Ä˱ͮɟ̿˱ǵˍˍΰڂ΢ɟڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟڂͮ΢́ڂ̿ɟˍɟΞǵ˱ͮڂͮ͝ǵͮɟ͝ڂ΢ɟڂʡɎɟ˱ͮʡɿʡɟɎ ̵̿ɟΞʡ́ͽ͝ˍΰմڂ ڂǵ˱Ɏڂ նڂͮʎʡ͝ڂͮʡ˪ɟڂͮʎɟΰڂǵ̿ɟڂ͝ʡ˪̵ˍɟ ɟ˱ͽ˪͝ڂǵʄǵʡ˱հڂ͝ʡ˱ɂɟڂǵˍˍڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂ΢ʡˍˍڂȻɟڂʎǵ˱ɎˍɟɎڂȻΰڂ́ͽ̿ڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟմ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԊԅ ĩɟΫͮհڂ΢ɟڂ˱ɟɟɎڂǵڂ˪ɟɂʎǵ˱ʡ͝˪ڂͮ́ڂ˪́Ξɟڂͮʎɟڂͮ͝ǵͮɟڂɿ́̿΢ǵ̿Ɏձڂǆʎɟ˱ڂ΢ɟڂͽ͝ɟɎ ͮʎɟڂͮ͝ǵͮɟڂ̵ǵͮͮɟ̿˱հڂ΢ɟڂʎǵɎڂǵڂ ڂ˪ɟͮʎ́Ɏڂ́˱ڂɟǵɂʎڂͮ͝ǵͮɟڂɂˍǵ͝͝ձڂ@ΰ ͽ͝ʡ˱ʄڂ̵ǵ̿ͮʡǵˍ͝հڂʎ́΢ɟΞɟ̿հڂ΢ɟڂɂǵ˱ڂˍʡͮ͝ɟ˱ڂͮ́ڂǵʄʄ̿ɟʄǵͮɟڂɟΞɟ˱ͮ͝ڂͮ́ڂɂʎǵ˱ʄɟڂͮʎɟ ͮ͝ǵͮɟմ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԊԆ ĩɟΫͮհڂ΢ɟڂ˱ɟɟɎڂ́͝˪ɟڂ˪ɟͮʎ́Ɏ͝ڂͮ́ڂ̿ɟǵɎڂͮ͝ǵͮɟڂɿ̿́˪ڂ́ͽ̿ڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟڂǵ˱Ɏ ͮʎɟΰڂˍ́́˅ڂˍʡ˅ɟڂͮʎʡ͝մ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԊԇ ˱Ɏڂɿʡ˱ǵˍˍΰհڂ΢ɟڂʎ́́˅ڂɟΞɟ̿ΰͮʎʡ˱ʄڂͽ̵ڂʡ˱ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮմ


public function addIten(/* .. »/): self Af (1 $this-dstaterchangesALLoued()) 4 throw new CartCannotBechanged(); Ww public function Lock(: sot Af (SthisstateisLocked()) { ‘throw new CartCannotBeLocked(); , Ww + public function umtock(): self { Af (1 Sthissstateristocked()) ‘throw new CartCannotBeUntocked(); , Ww + public function fail( 2 self Af (1 SthissstateeanFailQ) ¢ throw new CartCannotFail(); Ww


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԊԊ ǆɟڂʎǵΞɟ˱՟ͮڂɎ́˱ɟڂǵ˱ΰͮʎʡ˱ʄڂ˱ɟ΢ڂɂ́˪̵ǵ̿ɟɎڂͮ́ڂͽ͝ʡ˱ʄڂͮʎɟڂͮ͝ǵͮɟڂ̵ǵͮͮɟ̿˱հڂȻͽͮ ͽ͝ʡ˱ʄڂǵڂ̵ǵ̿ͮʡǵˍڂǵ͝ڂǵڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟڂʎǵ͝ڂ́͝˪ɟڂǵɎΞǵ˱ͮǵʄɟ͝մ ʡͮ՟͝ڂɂ́˱ɂɟ̵ͮͽǵˍˍΰڂɟǵ͝ʡɟ̿ڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂ͝ʡ˱ɂɟڂɟΞɟ̿ΰͮʎʡ˱ʄڂ̿ɟˍǵͮɟɎڂͮ́ڂͮ͝ǵͮɟ͝ ʡ͝ڂ˅ɟ̵ͮڂʡ˱ڂͮʎɟڂ͝ǵ˪ɟڂɂˍǵ͝͝ն ʡͮ՟͝ڂɟǵ͝ʡɟ̿ڂͮ́ڂͮɟͮ͝ڂ΢ʡͮʎ́ͽͮڂɎɟ̵ɟ˱Ɏɟ˱ɂʡɟ͝նڂǵ˱Ɏ ʡͮڂ˪́Ξɟ͝ڂǵˍˍڂͮ͝ǵͮɟڂˍ́ʄʡɂڂǵ΢ǵΰڂɿ̿́˪ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ΢ʎʡˍɟڂͮ͝ʡˍˍڂȻɟʡ˱ʄ ǵȻˍɟڂͮ́ڂˍʡͮ͝ɟ˱ڂͮ́ڂɟΞɟ˱ͮ͝ձ Վ Վ Վ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԊԋ ͝ڂ˪ɟ˱ͮʡ́˱ɟɎڂȻɟɿ́̿ɟմڂͮɟͮ͝ʡ˱ʄڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟ͝ڂʡ˱ڂʡ́͝ˍǵͮʡ́˱ڂʡ͝ڂΞɟ̿ΰڂ͝ʡ˪̵ˍɟձ Ǔ́ͽڂ́ɿͮɟ˱ڂʎǵΞɟڂͮ́ڂͮɟͮ͝ڂ˪ǵ˱ΰڂͮ͝ǵͮɟڂɂ́˪Ȼʡ˱ǵͮʡ́˱͝հڂȻͽͮڂɟǵɂʎڂͮɟͮ͝ڂ΢ʡˍˍڂȻɟڂ́˱ˍΰ ͮ΢́ڂ́̿ڂͮʎ̿ɟɟڂˍʡ˱ɟ͝ڂ́ɿڂɂ́Ɏɟձڂ ɟ̿ɟڂǵ̿ɟڂǵڂɿɟ΢ڂɟΫǵ˪̵ˍɟ͝մ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԊԍ ǆɟ՟Ξɟڂ˱́΢ڂ͝ɟɟ˱ڂͮʎ̿ɟɟڂ΢ǵΰ͝ڂͮ́ڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂͮ͝ǵͮɟմڂͽ͝ʡ˱ʄڂǵڂͮ͝ǵͮͽ͝ڂɟ˱ͽ˪հ ͽ͝ʡ˱ʄڂͮʎɟڂͮ͝ǵͮɟڂ̵ǵͮͮɟ̿˱ڂ́̿ڂ˪́Ɏɟˍˍʡ˱ʄڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍڂǵ͝ڂǵڂͮ͝ǵͮɟ ˪ǵɂʎʡ˱ɟձڂÄڂɎɟˍʡȻɟ̿ǵͮɟˍΰڂ΢ǵ˱ͮɟɎڂͮ́ڂ͝ʎǵ̿ɟڂǵˍˍڂͮʎ̿ɟɟڂ΢ʡͮʎڂΰ́ͽڂ͝ʡ˱ɂɟڂɎʡɿɿɟ̿ɟ˱ͮ ̵̿́Ȼˍɟ˪͝ڂ̿ɟ̻ͽʡ̿ɟڂɎʡɿɿɟ̿ɟ˱ͮڂ́͝ˍͽͮʡ́˱͝ձ Ɨɟͮ͝ʡ˱ʄڂͮʎɟڂͮ͝ǵͮɟڂɿˍ́΢ڂʡ˱ڂʡ́͝ˍǵͮʡ́˱ڂʡ͝ڂΞɟ̿ΰڂ̵́΢ɟ̿ɿͽˍձڂÄͮ՟͝ڂɟǵ͝ΰڂͮ́ڂɂ́Ξɟ̿ڂǵˍˍ ̵́͝͝ʡȻˍɟڂ͝ɂɟ˱ǵ̿ʡ́͝ڂǵ˱ɎڂȻɟڂ͝ͽ̿ɟڂΰ́ͽ̿ڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟڂ΢́̿˅͝ڂǵ͝ڂʡ˱ͮɟ˱ɎɟɎ ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂͮ͝ǵͮɟڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮձڂżɟ˪ɟ˪Ȼɟ̿ڂͮʎǵͮڂΰ́ͽ՟ˍˍڂǵˍ́͝ڂʎǵΞɟڂͮ́ ͮɟͮ͝ڂɂ́̿̿ɟɂͮڂͽ͝ǵʄɟڂ́ɿڂΰ́ͽ̿ڂͮ͝ǵͮɟڂ˪ǵɂʎʡ˱ɟڂ΢ʡͮʎʡ˱ڂΰ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͽ͝ʡ˱ʄ ǵʄʄ̿ɟʄǵͮɟڂɿǵ˅ɟ͝հڂȻͽͮڂΰ́ͽڂɎ́˱՟ͮڂʎǵΞɟڂͮ́ڂͮɟͮ͝ڂǵˍˍڂͮ̿ǵ˱͝ʡͮʡ́˱ڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂ́˱ ͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂǵ˱ΰ˪́̿ɟڂՈڂͮʎǵͮ՟͝ڂǵˍ̿ɟǵɎΰڂʎǵ˱ɎˍɟɎڂȻΰڂͮʎɟڂͮ͝ǵͮɟ՟͝ڂͽ˱ʡͮڂͮɟͮ͝ձ


ԆԇձڂƉͮǵͮɟڂġǵɂʎʡ˱ɟ͝ڂ΢ʡͮʎڂʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ ԆԊԎ Čɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂͮʎǵͮڂͮ͝ǵͮɟڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮڂʡ͝ڂ́˱ɟڂ́ɿڂͮʎɟڂ˪́ͮ͝ڂɂ̿ͽɂʡǵˍڂ̵ǵ̿ͮ͝ڂ́ɿ ΰ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱հڂ́͝ڂΰ́ͽڂ͝ʎ́ͽˍɎڂɂǵ̿ɟɿͽˍˍΰڂͮʎʡ˱˅ڂǵȻ́ͽͮڂ΢ʎʡɂʎڂ́͝ˍͽͮʡ́˱ڂɿʡͮ͝ ΰ́ͽ̿ڂ̵̿́ʽɟɂͮ՟͝ڂ˱ɟɟɎ͝ڂͮʎɟڂȻɟͮ͝ձڂǓ́ͽڂɂǵ˱հڂ́ɿڂɂ́ͽ̿͝ɟհڂ͝΢ʡͮɂʎڂͮ̿͝ǵͮɟʄʡɟ͝ Ȼɟͮ΢ɟɟ˱ڂǵʄʄ̿ɟʄǵͮɟ͝ڂ͝ʡ˱ɂɟڂͮʎɟ̿ɟ՟͝ڂ˱́ڂ̿ͽˍɟڂ͝ǵΰʡ˱ʄڂΰ́ͽڂ͝ʎ́ͽˍɎڂǵ̵̵ˍΰڂͮʎɟ ͝ǵ˪ɟڂ̵ǵͮͮɟ̿˱ڂɟΞɟ̿ΰ΢ʎɟ̿ɟձ ǆʎǵͮ՟͝ڂ˪́̿ɟհڂΰ́ͽ՟ˍˍڂǵˍ΢ǵΰ͝ڂȻɟڂǵȻˍɟڂͮ́ڂ͝΢ʡͮɂʎڂȻɟͮ΢ɟɟ˱ڂͮ͝ǵͮɟڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮ ͮ̿͝ǵͮɟʄʡɟ͝ڂˍǵͮɟ̿ڂʡɿڂ̿ɟ̻ͽʡ̿ɟɎڂɟǵ͝ʡˍΰձڂƉʡ˱ɂɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂǵ̿ɟڂ̿ɟɂ́˱ͮ͝ʡͮͽͮɟɎ ́˱ڂͮʎɟڂɿˍΰڂǵ˱ɎڂȻɟɂǵͽ͝ɟڂͮʎɟʡ̿ڂͮ͝ǵͮɟڂˍʡΞɟ͝ڂʡ˱ڂ˪ɟ˪́̿ΰհڂΰ́ͽڂɎ́˱՟ͮڂʎǵΞɟڂͮ́ ΢́̿̿ΰڂǵȻ́ͽͮڂǵڂ˪ʡʄ̿ǵͮʡ́˱ڂ̵ǵͮʎڂ΢ʎɟ˱ڂ͝΢ʡͮɂʎʡ˱ʄڂɿ̿́˪ڂͮʎɟڂɟ˱ͽ˪ڂǵ̵̵̿́ǵɂʎڂͮ́հ ɿ́̿ڂɟΫǵ˪̵ˍɟհڂ̵ǵ̿ͮʡǵˍ͝ձ Ɨʎʡ͝ڂʡ˱Ո˪ɟ˪́̿ΰڂɿˍɟΫʡȻʡˍʡͮΰڂʡ͝ڂǵɂͮͽǵˍˍΰڂ́˱ɟڂ́ɿڂͮʎɟڂȻɟ˱ɟɿʡͮ͝ڂΰ́ͽ՟ˍˍڂɂ́˪ɟڂͮ́ ˍ́Ξɟڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ԆԊԏ ƣ̵ڂͽ˱ͮʡˍڂͮʎʡ͝ڂ̵́ʡ˱ͮհڂ΢ɟڂʎǵΞɟڂǵΞ́ʡɎɟɎڂǵڂ΢ɟˍˍՈ˅˱́΢˱ڂ̵ǵ̿ǵɎʡʄ˪ڂʡ˱ڂɟΞɟ˱ͮՈ Ɏ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪͝ձڂƗʎɟڂ̿ɟǵ́͝˱ڂʡ͝ڂͮʎǵͮڂ΢ɟڂ͝ʡ˪̵ˍΰڂɎʡɎ˱՟ͮڂʎǵΞɟڂǵڂ˱ɟɟɎڂɿ́̿ڂʡͮհ ˪́ͮ͝ˍΰڂȻɟɂǵͽ͝ɟڂǵˍˍڂɂʎǵ̵ͮɟ̿͝ڂͽ̵ڂͽ˱ͮʡˍڂ˱́΢ڂǵ͝͝ͽ˪ɟɎڂ΢ɟ՟̿ɟڂ΢́̿˅ʡ˱ʄڂʡ˱ڂǵ ͝ʡ˱ʄˍɟڂǵ̵̵ˍʡɂǵͮʡ́˱ڂ΢ʡͮʎڂǵڂˍʡ˱ɟǵ̿ڂ̵̿́ʄ̿ǵ˪ڂɿˍ́΢ձڂÄ˱ڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂ΢ɟ՟ˍˍڂˍ́́˅ڂǵͮ ΢ʎǵͮڂ΢ɟ՟Ξɟڂ˪ʡ͝͝ɟɎڂՈڂȻ́ͮʎڂͮʎɟڂȻɟ˱ɟɿʡͮ͝ڂͮʎǵͮڂȻ̿ʡ˱ʄ͝ڂǵ˱Ɏڂǵˍ́͝ڂͮʎɟڂǵɎɎɟɎ Ɏʡɿɿʡɂͽˍͮʡɟ͝ձڂǆɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɎʡ͝ɂͽ͝͝ڂɂ́˪˪ǵ˱Ɏ͝ڂǵ˱Ɏڂɂ́˪˪ǵ˱Ɏڂʎǵ˱Ɏˍɟ̿͝ձ Ä˱ڂǵڂ΢ǵΰհڂ΢ɟ՟Ξɟڂǵˍ̿ɟǵɎΰڂͽ͝ɟɎڂǵڂɂ́˱ɂɟ̵ͮڂ͝ʡ˪ʡˍǵ̿ڂͮ́ڂɂ́˪˪ǵ˱Ɏ͝ڂǵ˱Ɏڂʎǵ˱Ɏˍɟ̿͝ ͝ʡ˱ɂɟڂͮʎɟڂȻɟʄʡ˱˱ʡ˱ʄڂ́ɿڂͮʎʡ͝ڂȻ́́˅ڂՈڂ΢ɟڂɂǵˍˍɟɎڂͮʎɟ˪ڂգǵɂͮʡ́˱͝դձڂ@́ͮʎ ɂ́˪˪ǵ˱Ɏ͝ڂǵ˱Ɏڂʎǵ˱Ɏˍɟ̿͝ڂʎǵΞɟڂͮʎɟڂ͝ǵ˪ɟڂʄ́ǵˍ͝մ ͮ́ڂ˪́ΞɟڂȻͽ͝ʡ˱ɟ͝͝ڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂǵ΢ǵΰڂɿ̿́˪ڂɟ˱ͮ̿ΰڂ̵́ʡ˱ͮ͝ڂˍʡ˅ɟڂɂ́˱ͮ̿́ˍˍɟ̿͝ ́̿ڂHĖÄڂɂ́˪˪ǵ˱Ɏ͝նڂǵ˱Ɏ Ξʡ͝ͽǵˍʡ͝ɟڂͮʎɟڂʡ˱ͮɟ˱ͮڂ́ɿڂ́ͽ̿ڂɂ́Ɏɟձ ˱ڂǵɂͮʡ́˱ڂɟ͝͝ɟ˱ͮʡǵˍˍΰڂɟ˱ɂǵ̵͝ͽˍǵͮɟ͝ڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮ՟͝ڂ˱ɟɟɎɟɎڂɿ́̿ ́͝˪ɟͮʎʡ˱ʄڂͮ́ڂʎǵ̵̵ɟ˱ڂʡ˱ڂͮʎɟڂǵ̵̵ˍʡɂǵͮʡ́˱ձڂ̿́˪ڂͮʎɟڂ́ͽͮ͝ʡɎɟڂՌڂɂ́˱ͮ̿́ˍˍɟ̿͝ڂ́̿ HĖÄڂǵ̵̵ˍʡɂǵͮʡ́˱͝ڂՌڂ΢ɟ՟̿ɟڂ˱́ͮڂʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ڂʎ́΢ڂǵ˱ڂǵɂͮʡ́˱ڂʡ͝ڂ̵ɟ̿ɿ́̿˪ɟɎհ ̿ǵͮʎɟ̿ڂ΢ɟڂʽͽͮ͝ڂ΢ǵ˱ͮڂʡͮڂͮ́ڂʎǵ̵̵ɟ˱ڂǵ˱Ɏڂ̿ɟͮͽ̿˱ڂͮʎɟڂɂ́̿̿ɟɂͮڂ̿ɟ͝ͽˍͮձڂ͝ڂǵ˱ ɟΫǵ˪̵ˍɟհڂʡͮ՟͝ڂɟǵ͝ʡɟ̿ڂͮ́ڂ͝ǵΰڂգǵɎɎڂǵ˱ڂʡͮɟ˪ڂͮ́ڂǵڂɂǵ̿ͮդڂʡ˱ͮ͝ɟǵɎڂ́ɿڂգ̿ɟͮ̿ʡɟΞɟڂͮʎɟ ɂǵ̿ͮڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂǵɎɎڂǵ˱ڂʡͮɟ˪ڂͮ́ڂʡͮհڂ̵ɟ̿͝ʡͮ͝ڂʡͮڂǵ˱Ɏڂͮʎɟ˱ڂ̿ɟͮ̿ʡɟΞɟڂͮʎɟ ̵̿́ʽɟɂͮɟɎڂ̿ɟ͝ͽˍͮ͝դձ Վ Վ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ԆԊԐ H́˪˪ǵ˱Ɏ͝ڂ͝ɟ̿Ξɟڂͮʎɟڂ͝ǵ˪ɟڂ̵ͽ̵̿́͝ɟհڂȻͽͮڂͮʎɟΰڂɎʡɿɿɟ̿ڂͮ́ڂǵɂͮʡ́˱͝ڂʡ˱ڂͮʎǵͮڂͮʎɟ ɂ́˪˪ǵ˱Ɏڂǵ˱Ɏڂʡͮ͝ڂʎǵ˱Ɏˍɟ̿ڂǵ̿ɟڂ̵͝ˍʡͮڂʡ˱ͮ́ڂ͝ɟ̵ǵ̿ǵͮɟڂɂˍǵ͝͝ɟ͝ձڂćͽͮ͝ڂˍʡ˅ɟڂɟΞɟ˱ͮ͝հ ɂ́˪˪ǵ˱Ɏ͝ڂǵ̿ɟڂ͝ʡ˪̵ˍɟڂɎǵͮǵڂ́Ȼʽɟɂͮ͝հڂ΢ʎʡˍɟڂͮʎɟʡ̿ڂʎǵ˱Ɏˍɟ̿ڂ˅˱́΢͝ڂʎ́΢ڂͮ́ڂɎɟǵˍ ΢ʡͮʎڂͮʎɟ˪ձڂƗ́ڂ˪ǵ̵ڂǵڂɂ́˪˪ǵ˱Ɏڂͮ́ڂʡͮ͝ڂʎǵ˱Ɏˍɟ̿հڂͮʎɟ̿ɟ՟͝ڂǵڂɂ́˪˪ǵ˱ɎڂȻͽ͝ڂʡ˱ Ȼɟͮ΢ɟɟ˱հڂʽͽͮ͝ڂˍʡ˅ɟڂͮʎɟڂɟΞɟ˱ͮڂȻͽ͝ձ ǆʎΰڂͮʎɟڂǵɎɎɟɎڂɂ́˪̵ˍɟΫʡͮΰԬڂƗʎʡ͝ڂʡ˱Ɏʡ̿ɟɂͮڂǵ̵̵̿́ǵɂʎڂ́ɿɿɟ̿͝ڂͮʎɟڂ͝ǵ˪ɟ ǵɎΞǵ˱ͮǵʄɟ͝ڂǵ͝ڂ΢ʡͮʎڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂǵ˱ڂɟΞɟ˱ͮڂȻͽ͝մڂʡͮڂ̵͝ˍʡͮ͝ڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂʡ˱ڂ˪́̿ɟ ˍ́́͝ɟˍΰڂɂ́ͽ̵ˍɟɎڂɂ́˪̵́˱ɟ˱ͮ͝ڂͮʎǵͮڂǵ̿ɟڂɟǵ͝ʡɟ̿ڂͮ́ڂ͝ɂǵˍɟձڂľɿڂɂ́ͽ̿͝ɟհڂΰ́ͽ̿ ̵̿́ʽɟɂͮڂ˪ʡʄʎͮڂ˱́ͮڂ˱ɟɟɎڂͮʎʡ͝ڂǵɎɎʡͮʡ́˱ǵˍڂɿˍɟΫʡȻʡˍʡͮΰհڂ΢ʎʡɂʎڂʡ͝ڂ΢ʎΰڂÄڂ΢ǵʡͮɟɎڂͮ́ Ȼ̿ʡ˱ʄڂʡͮڂͽ̵ڂͽ˱ͮʡˍڂ˱́΢ձڂÄͮ՟͝ڂɟ˱ͮʡ̿ɟˍΰڂ̵́͝͝ʡȻˍɟڂͮʎǵͮڂΰ́ͽ՟ˍˍڂ˱ɟΞɟ̿ڂ˱ɟɟɎڂǵ ɂ́˪˪ǵ˱ɎڂȻͽ͝ڂͮʎǵͮհڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂɂǵ˱ڂʎǵ˱Ɏˍɟڂɂ́˪˪ǵ˱Ɏ͝ڂǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ˍΰ ́̿ڂɎʡ̵͝ǵͮɂʎڂͮʎɟ˪ڂͮ́ڂ́ͮʎɟ̿ڂ͝ɟ̿Ξɟ̿͝ڂʡɿڂΰ́ͽ՟̿ɟڂȻͽʡˍɎʡ˱ʄڂǵڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪ձ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ Ԇԋԅ @ɟɿ́̿ɟڂɿͽ̿ͮʎɟ̿ڂɎʡ͝ɂͽ͝͝ʡ˱ʄڂͮʎɟڂȻɟ˱ɟɿʡͮ͝ڂǵ˱ɎڂɎʡɿɿʡɂͽˍͮʡɟ͝ڂ́ɿڂǵڂɂ́˪˪ǵ˱ɎڂȻͽ͝հ ˍɟͮ՟͝ڂ͝ɟɟڂ΢ʎǵͮڂʡͮڂˍ́́˅͝ڂˍʡ˅ɟڂʡ˱ڂ̵̿ǵɂͮʡɂɟձڂ ɟ̿ɟ՟͝ڂǵڂɂ́˪˪ǵ˱ɎڂͮʎǵͮڂǵɎɎ͝ڂǵ˱ڂʡͮɟ˪ ͮ́ڂǵڂɂǵ̿ͮմ ĩ́ͮɟڂͮʎǵͮڂΰ́ͽڂɂǵ˱ڂɂʎɟɂ˅́ͽͮڂͮʎɟڂ ڂȻ̿ǵ˱ɂʎڂ́ɿڂͮʎɟڂɎɟ˪́ڂǵ̵̵ڂͮ́ ͝ɟɟڂʡͮڂʡ˪̵ˍɟ˪ɟ˱ͮɟɎڂɿ́̿ڂͮʎɟڂɂǵ̿ͮڂǵʄʄ̿ɟʄǵͮɟձ Ǔ́ͽڂ˪ʡʄʎͮڂʎǵΞɟڂ˱́ͮʡɂɟɎڂͮʎǵͮڂɂ́˪˪ǵ˱Ɏ͝ڂɂǵ˱ڂȻɟڂ˪ǵ̵̵ɟɎڂǵͽͮ́˪ǵͮʡɂǵˍˍΰڂͮ́ ǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͽ͝ʡ˱ʄڂǵͮͮ̿ʡȻͽͮɟ͝ձڂƗʎʡ͝ڂɟ͝͝ɟ˱ͮʡǵˍˍΰڂ˪ǵ˅ɟ͝ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟ ˪ɟͮʎ́Ɏڂͮʎɟڂɂ́˪˪ǵ˱Ɏڂʎǵ˱Ɏˍɟ̿ձڂƗʎʡ͝ڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂ΢ǵ͝ڂʡ˱̵͝ʡ̿ɟɎڂȻΰڂΫ́˱հ ǵڂ̵̵́ͽˍǵ̿ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɿ̿ǵ˪ɟ΢́̿˅ڂʡ˱ڂͮʎɟڂćǵΞǵڂ΢́̿ˍɎձڂÄͮ՟͝ڂǵڂ͝ʎ́̿ͮɂͽͮڂɿ́̿ ˱́ͮڂʎǵΞʡ˱ʄڂͮ́ڂ˪ǵ˱ͽǵˍˍΰڂ΢̿ʡͮɟڂˍ́ͮ͝ڂ́ɿڂʎǵ˱Ɏˍɟ̿͝ڂͮʎǵͮڂǵˍ΢ǵΰ͝ڂɎ́ڂͮʎɟڂ͝ǵ˪ɟ ͮʎʡ˱ʄմڂ̿ɟͮ̿ʡɟΞʡ˱ʄڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟհڂɂǵˍˍʡ˱ʄڂǵڂ˪ɟͮʎ́Ɏڂǵ˱Ɏڂ̵ɟ̿͝ʡͮ͝ʡ˱ʄڂͮʎɟ ɂʎǵ˱ʄɟ͝ձ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ԆԋԆ @ɟʎʡ˱Ɏڂͮʎɟڂ͝ɂɟ˱ɟ͝ڂͮʎʡ͝ڂɂ́˪˪ǵ˱Ɏڂ΢ʡˍˍڂȻɟڂ˪ǵ̵̵ɟɎڂͮ́ڂͮʎɟ հڂͽ͝ʡ˱ʄڂͮʎɟڂ ڂǵ͝ڂͮʎɟڂʡɎɟ˱ͮʡɿʡɟ̿ձڂÄͮڂ΢ʡˍˍڂ͝ɟǵ̿ɂʎڂɿ́̿ ǵڂ˪ɟͮʎ́Ɏڂ́˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮʎǵͮڂʎǵ˱Ɏˍɟ͝ڂͮʎʡ͝ڂɂ́˪˪ǵ˱ɎڂȻǵ͝ɟɎڂ́˱ڂʡͮ͝ ͮΰ̵ɟձ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ Ԇԋԇ ɟ̿ɟڂ΢ɟڂǵ̿̿ʡΞɟɎڂǵͮڂǵ˱ڂʡ˪̵́̿ͮǵ˱ͮڂǵɎΞǵ˱ͮǵʄɟڂ́ɿڂͽ͝ʡ˱ʄڂǵڂɂ́˪˪ǵ˱ɎڂȻͽ͝ձ H́˪˪ǵ˱Ɏ͝ڂǵˍ́͝ڂ΢́̿˅ڂ΢ʡͮʎڂǵʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍ͝հڂ΢ʎʡɂʎڂ˪ɟǵ˱͝ڂͮʎǵͮڂ΢ɟڂɎ́˱՟ͮ ˱ɟɟɎڂǵڂ˪ǵ˱ͽǵˍڂ˪ǵ̵̵ʡ˱ʄڂȻɟͮ΢ɟɟ˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ˪ɟͮʎ́Ɏ͝ڂǵ˱Ɏڂͮʎɟ ̵ǵ̿ͮʡǵˍڂ˪ɟͮʎ́Ɏ͝ڂǵ˱ΰ˪́̿ɟձڂżɟ˪ɟ˪Ȼɟ̿ڂʎ́΢ڂ΢ɟڂ̵̿́ΞʡɎɟɎڂգ̵̿́Ϋΰڂ˪ɟͮʎ́Ɏ͝դ ́˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ˱ڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ڂɂʎǵ̵ͮɟ̿ԬڂƗʎɟΰڂˍ́́˅ɟɎڂˍʡ˅ɟڂͮʎʡ͝մ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ Ԇԋԉ Ɨʎɟڂɂ́˪˪ǵ˱ɎڂȻͽ͝ڂ̵̿́ΞʡɎɟɎڂ΢ʡͮʎڂͮʎɟڂ͝ʎ̵́ڂ̵ǵɂ˅ǵʄɟڂʡ͝ڂ͝˪ǵ̿ͮڂɟ˱́ͽʄʎڂͮ́ ˅˱́΢ڂͮʎǵͮڂɂ́˪˪ǵ˱Ɏ͝ڂ͝ʎ́ͽˍɎڂǵˍ́͝ڂȻɟڂ̵ǵ͝͝ɟɎڂͮ́ڂǵʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍ͝հ ˪ɟǵ˱ʡ˱ʄڂ΢ɟڂɎ́˱՟ͮڂ˱ɟɟɎڂͮ́ڂ̵̿́ΞʡɎɟڂͮʎ́͝ɟڂ̵̿́Ϋΰڂ˪ɟͮʎ́Ɏ͝ڂǵ˱ΰ˪́̿ɟձڂľͽ̿ ڂ̵ǵ̿ͮʡǵˍڂ΢́ͽˍɎڂˍ́́˅ڂˍʡ˅ɟڂͮʎʡ͝մ ˱Ɏڂ ڂ΢́ͽˍɎ˱՟ͮڂ˱ɟɟɎڂͮʎ́͝ɟڂ ڂǵ˱Ɏ ڂǵ˱ΰ˪́̿ɟձ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ԆԋԊ ǆʎɟ˱ɟΞɟ̿ڂǵڂɂ́˪˪ǵ˱Ɏڂʡ͝ڂɎʡ̵͝ǵͮɂʎɟɎհڂͮʎɟڂɂ́˪˪ǵ˱ɎڂȻͽ͝ڂ΢ʡˍˍڂǵͽͮ́˪ǵͮʡɂǵˍˍΰ ̿ɟ́͝ˍΞɟڂͮʎɟڂɂ́̿̿ɟɂͮڂʎǵ˱Ɏˍɟ̿ڂ˪ɟͮʎ́ɎڂȻǵ͝ɟɎڂ́˱ڂʡͮ͝ڂǵͮͮ̿ʡȻͽͮɟ͝ڂǵ˱Ɏڂͮʎɟڂͮΰ̵ɟ ʎʡ˱ͮڂʡ˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂԲ́̿ڂ́˱ɟڂ́ɿڂʡͮ͝ڂ̵ǵ̿ͮʡǵˍ͝ԳձڂƉ́ڂɎʡ̵͝ǵͮɂʎʡ˱ʄڂǵ ɂ́˪˪ǵ˱ɎڂȻɟɂ́˪ɟ͝ڂǵ͝ڂͮ̿ʡΞʡǵˍڂǵ͝ڂͮʎʡ͝մ ǆʡͮʎڂͮʎɟڂȻǵ͝ʡɂ͝ڂ́ͽͮڂ́ɿڂͮʎɟڂ΢ǵΰհڂͮʎɟ̿ɟڂǵ̿ɟڂǵڂɿɟ΢ڂ˪́̿ɟڂͮʎʡ˱ʄ͝ڂ΢ɟڂ˱ɟɟɎڂͮ́ Ɏʡ͝ɂͽ͝͝ձ ʡ̿ͮ͝հڂͮʎɟ̿ɟ՟͝ڂǵˍ΢ǵΰ͝ڂǵڂ́˱ɟՈͮ́Ո́˱ɟڂ˪ǵ̵̵ʡ˱ʄڂȻɟͮ΢ɟɟ˱ڂɂ́˪˪ǵ˱Ɏ͝ڂǵ˱Ɏڂͮʎɟʡ̿ ʎǵ˱Ɏˍɟ̿͝ձڂƗʎǵͮ՟͝ڂȻɟɂǵͽ͝ɟڂǵڂʎǵ˱Ɏˍɟ̿ڂʡ͝ڂǵˍˍ́΢ɟɎڂͮ́ڂ̿ɟͮͽ̿˱ڂǵڂ̿ɟ͝ͽˍͮڂͮ́ڂʡ˱Ɏʡɂǵͮɟ ͮʎǵͮڂͮʎɟڂɂ́˪˪ǵ˱Ɏڂ΢ǵ͝ڂ͝ͽɂɂɟ͝͝ɿͽˍˍΰڂʎǵ˱ɎˍɟɎڂ́̿ڂ˱́ͮձڂ ́΢ɟΞɟ̿հڂ΢́̿˅ʡ˱ʄ ΢ʡͮʎڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂǵ͝ڂɂ́˪˪ǵ˱Ɏڂʎǵ˱Ɏˍɟ̿͝ڂ˪ǵ˅ɟ͝ڂͮʎʡ͝ڂǵ ˍʡͮͮˍɟڂ˪́̿ɟڂɎʡɿɿʡɂͽˍͮڂ͝ʡ˱ɂɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ڂ͝ʎ́ͽˍɎ˱՟ͮڂ̿ɟͮͽ̿˱


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ Ԇԋԋ ǵ˱ΰͮʎʡ˱ʄձڂ́̿ڂɟΫǵ˪̵ˍɟհڂ΢ɟڂ΢́˱՟ͮڂȻɟڂǵȻˍɟڂͮ́ڂɎʡ̿ɟɂͮˍΰڂ̿ɟͮͽ̿˱ڂǵڂ̿ɟ͝ͽˍͮڂˍʡ˅ɟڂǵ ̵̿́ʽɟɂͮʡ́˱նڂȻͽͮڂ΢ɟڂɂǵ˱ڂͮʎ̿́΢ڂɟΫɂɟ̵ͮʡ́˱͝ڂͮ́ڂʡ˱Ɏʡɂǵͮɟڂͮʎǵͮڂ́͝˪ɟͮʎʡ˱ʄڂ΢ɟ˱ͮ ΢̿́˱ʄձڂǓ́ͽڂǵˍ̿ɟǵɎΰڂ˅˱́΢ڂǵȻ́ͽͮڂͮʎɟڂʡ˱Ɏʡ̿ɟɂͮڂɂʎǵ̿ǵɂͮɟ̿ڂ́ɿڂǵ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ Ɏɟ͝ʡʄ˱հڂ́͝ڂΰ́ͽڂ˅˱́΢ڂͮʎɟ̿ɟڂǵ̿ɟڂȻ́ͮʎڂȻɟ˱ɟɿʡͮ͝ڂǵ˱ɎڂɎ́΢˱͝ʡɎɟ͝ձ Ä˱ڂ̵̿ǵɂͮʡɂɟհڂͮʎʡ͝ڂ˪ɟǵ˱͝ڂ΢ɟ՟ˍˍڂʎǵΞɟڂͮ́ڂ̿ɟ́͝ˍΞɟڂͮʎɟڂɟΫ̵ɟɂͮɟɎڂ̿ɟ͝ͽˍͮڂǵɿͮɟ̿ ̿ͽ˱˱ʡ˱ʄڂǵڂɂ́˪˪ǵ˱Ɏڂ˪ǵ˱ͽǵˍˍΰմ ˍ́͝հڂ˅ɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂͮʎǵͮڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂ́ɿڂɂ́˪˪ǵ˱Ɏ͝ڂɂǵ˱ڂȻɟڂ̻ͽɟͽɟɎڂԲˍʡ˅ɟ ̵̿́ʽɟɂͮʡ́˱͝ڂ́̿ڂ̿ɟǵɂͮ́̿͝հڂɿ́̿ڂɟΫǵ˪̵ˍɟԳձڂƗʎǵͮڂ˪ɟǵ˱͝ڂ΢ɟڂ˪ʡʄʎͮڂ˱́ͮڂȻɟڂǵȻˍɟڂͮ́ ʡ˪˪ɟɎʡǵͮɟˍΰڂ̿ɟͮͽ̿˱ڂǵڂ̿ɟ͝ͽˍͮڂˍʡ˅ɟڂ΢ʡͮʎڂɎʡɎڂʡ˱ڂͮʎɟڂɟΫǵ˪̵ˍɟڂǵȻ́Ξɟձڂ́̿ ɟΫǵ˪̵ˍɟհڂʡ˪ǵʄʡ˱ɟڂͮʎǵͮڂɂ̿ɟǵͮʡ˱ʄڂǵڂ̵ǵΰ˪ɟ˱ͮڂʡ˱Ξ́ˍΞɟ͝ڂɂ́˪˪ͽ˱ʡɂǵͮʡ́˱ڂ΢ʡͮʎ ǵ˱ڂɟΫͮɟ̿˱ǵˍڂ̵ǵΰ˪ɟ˱ͮڂ̵̿́ΞʡɎɟ̿ձڂƗʎʡ͝ڂ˪ʡʄʎͮڂͮǵ˅ɟڂǵڂɂ́ͽ̵ˍɟڂ́ɿڂ͝ɟɂ́˱Ɏ͝հ ˪ǵΰȻɟڂɟΞɟ˱ڂ˪ʡ˱ͽͮɟ͝ձ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ Ԇԋԍ Ɖ́ˍΞʡ˱ʄڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂʡ͝͝ͽɟ͝ڂ̿ɟ̻ͽʡ̿ɟڂͽ͝ڂͮ́ڂȻͽʡˍɎڂ́ͽ̿ڂɿ̿́˱ͮɟ˱Ɏڂ΢ʡͮʎڂǵ˱ ǵ͝ΰ˱ɂڂ˪ʡ˱Ɏ͝ɟͮձڂڂ́͝˪ɟ΢ʎǵͮڂ˱ǵʡΞɟڂ́͝ˍͽͮʡ́˱ڂɂ́ͽˍɎڂȻɟڂͮ́ڂ΢ǵʡͮڂʡ˱ڂͮʎɟ ɂ́˱ͮ̿́ˍˍɟ̿ڂȻɟɿ́̿ɟڂ̿ɟͮͽ̿˱ʡ˱ʄմ Ɨʎ́ͽʄʎڂΰ́ͽڂɂ́ͽˍɎڂǵ̿ʄͽɟڂͮʎǵͮڂͮʎʡ͝ڂʡ͝ڂǵڂ̿ǵͮʎɟ̿ڂ͝˅ɟͮɂʎΰڂ́͝ˍͽͮʡ́˱մڂ΢ʎǵͮڂʡɿڂͮʎɟ ɟΫͮɟ̿˱ǵˍڂ̵ǵΰ˪ɟ˱ͮڂ̵̿́ΞʡɎɟ̿ڂʡ͝ڂɂͽ̿̿ɟ˱ͮˍΰڂͽ˱ǵΞǵʡˍǵȻˍɟԬڂǆʡˍˍڂ΢ɟڂ͝ʡ˪̵ˍΰڂ΢ǵʡͮڂɿ́̿ ǵڂͮʡ˪ɟ́ͽͮڂɟ̿̿́̿ԬڂƗʎǵͮ՟͝ڂ˱́ͮڂǵڂͽ͝ɟ̿Ոɿ̿ʡɟ˱Ɏˍΰڂ́͝ˍͽͮʡ́˱ձڂƗʎɟڂȻɟͮͮɟ̿ڂ́͝ˍͽͮʡ́˱հڂʡ˱ ͮʎʡ͝ڂɂǵ͝ɟհڂ΢ʡˍˍڂɎɟ̵ɟ˱Ɏڂ́˱ڂͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ɟ̻ͽʡ̿ɟ˪ɟ˱ͮ͝հڂȻͽͮڂ˪́ͮ͝ڂˍʡ˅ɟˍΰڂ΢ʡˍˍ ʡ˱Ξ́ˍΞɟڂ́˱ɟڂ́ɿڂͮ΢́ڂͮʎʡ˱ʄ͝մ ɂˍʡɟ˱ͮՈ͝ʡɎɟڂ̵́ˍˍʡ˱ʄڂɂ́˪Ȼʡ˱ɟɎڂ΢ʡͮʎڂǵڂͽ͝ɟ̿Ոɿ̿ʡɟ˱Ɏˍΰڂˍ́ǵɎʡ˱ʄڂ͝ɂ̿ɟɟ˱ڂͽ˱ͮʡˍ ͮʎɟڂ̵ǵΰ˪ɟ˱ͮڂʡ͝ڂ̵̿́ɂɟ͝͝ɟɎնڂ́̿ ͽ͝ʡ˱ʄڂǵڂɿ́̿˪ڂ́ɿڂǵ͝ΰ˱ɂڂɂ́˪˪ͽ˱ʡɂǵͮʡ́˱ڂˍʡ˅ɟڂɟ˪ǵʡˍڂͮ́ڂˍɟͮڂͮʎɟڂɂˍʡɟ˱ͮڂ˅˱́΢ ͮʎɟʡ̿ڂ̵ǵΰ˪ɟ˱ͮڂʡ͝ڂ̿ɟǵɎΰڂǵ˱Ɏڂɂǵ˱ڂȻɟڂ̵ǵʡɎձ Վ Վ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ԆԋԎ Ǔ́ͽڂɂǵ˱ڂ͝ɟɟڂʎ́΢ڂͮʎɟ̿ɟڂʡ͝˱՟ͮڂǵڂգͮɟɂʎ˱ʡɂǵˍˍΰڂɂ́̿̿ɟɂͮդڂǵ˱͝΢ɟ̿ڂͮ́ڂͮʎɟ͝ɟ ̻ͽɟͮ͝ʡ́˱͝հڂǵ͝ڂǵˍˍڂ΢ʡˍˍڂɎɟ̵ɟ˱Ɏڂ́˱ڂͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ڂ̿ɟ̻ͽʡ̿ɟ˪ɟ˱ͮ͝ձڂ ́΢ɟΞɟ̿հڂ΢ɟ Ɏ́ڂ˅˱́΢ڂͮʎǵͮڂ́ͽ̿ڂɂ́˱ͮ̿́ˍˍɟ̿ڂ͝ʎ́ͽˍɎ˱՟ͮڂ΢ǵʡͮڂͮ́ڂ̿ɟͮͽ̿˱ڂǵڂ̿ɟ͝ͽˍͮձڂÄ˱ͮ͝ɟǵɎհڂ΢ɟ՟ˍˍ ̿ɟͮͽ̿˱ڂͮʎɟڂ̵ǵΰ˪ɟ˱ͮڂͽͽʡɎڂ́͝ڂͮʎǵͮڂͮʎɟڂɿ̿́˱ͮɟ˱Ɏڂɂǵ˱ڂɎɟɂʡɎɟڂ΢ʎǵͮڂͮ́ڂɎ́ڂ΢ʡͮʎ ʡͮմ ˱́ͮʎɟ̿ڂɎɟͮǵʡˍڂ΢́̿ͮʎڂ˱́ͮʡ˱ʄڂʡ͝ڂͮʎǵͮڂɂ́˪˪ǵ˱Ɏ͝ڂ͝ʎ́ͽˍɎڂǵˍ΢ǵΰ͝ڂʎǵΞɟڂǵ ʎǵ˱Ɏˍɟ̿ձڂÄɿڂǵڂɂ́˪˪ǵ˱Ɏڂʄ́ɟ͝ڂͽ˱ʎǵ˱ɎˍɟɎհڂ΢ɟ՟ˍˍڂͮʎ̿́΢ڂǵ˱ڂɟΫɂɟ̵ͮʡ́˱ձڂƗʎʡ͝ڂʡ͝ڂǵ ͝ǵɿɟͮΰڂ˪ɟǵ͝ͽ̿ɟڂɿ́̿ڂ̵̿́ʄ̿ǵ˪˪ɟ̿͝հڂǵ͝ڂͮʎɟڂʡ˱Ɏʡ̿ɟɂͮڂɿˍ́΢ڂ́ɿڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿ ͝ΰͮ͝ɟ˪͝ڂ˪ʡʄʎͮڂ˪ǵ˅ɟڂʡͮڂɎʡɿɿʡɂͽˍͮڂͮ́ڂ̵́ͮ͝ڂ΢ʎɟͮʎɟ̿ڂǵڂɂ́˪˪ǵ˱Ɏڂʡ͝ڂǵɂͮͽǵˍˍΰ ʎǵ˱ɎˍɟɎڂ́̿ڂ˱́ͮձ ǆʡͮʎڂͮʎɟڂȻǵ͝ʡɂ͝ڂ́ͽͮڂ́ɿڂͮʎɟڂ΢ǵΰհڂͮʎɟ̿ɟڂǵ̿ɟڂ́͝˪ɟڂ˪́̿ɟڂͮʎʡ˱ʄ͝ڂͮ́ڂͮɟˍˍڂǵȻ́ͽͮ ͽ͝ʡ˱ʄڂɂ́˪˪ǵ˱ɎڂȻͽ͝ɟ͝ձڂʡ̿ͮ͝հڂͮʎɟ̿ɟ՟͝ڂǵˍ΢ǵΰ͝ڂǵڂ́˱ɟՈͮ́Ո́˱ɟڂ˪ǵ̵̵ʡ˱ʄ Ȼɟͮ΢ɟɟ˱ڂɂ́˪˪ǵ˱Ɏ͝ڂǵ˱Ɏڂͮʎɟʡ̿ڂʎǵ˱Ɏˍɟ̿͝ձڂƗʎǵͮ՟͝ڂȻɟɂǵͽ͝ɟڂǵڂʎǵ˱Ɏˍɟ̿ڂʡ͝ ǵˍˍ́΢ɟɎڂͮ́ڂ̿ɟͮͽ̿˱ڂǵڂ̿ɟ͝ͽˍͮڂͮ́ڂʡ˱Ɏʡɂǵͮɟڂͮʎǵͮڂͮʎɟڂɂ́˪˪ǵ˱Ɏڂ΢ǵ͝ڂʎǵ˱ɎˍɟɎڂ́̿ ˱́ͮձڂÄɿڂ΢ɟ՟̿ɟڂ΢́̿˅ʡ˱ʄڂ΢ʡͮʎڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝հڂ΢ɟڂ΢́˱՟ͮڂȻɟ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ Ԇԋԏ ǵȻˍɟڂͮ́ڂ̿ɟͮͽ̿˱ڂǵڂ̿ɟ͝ͽˍͮڂˍʡ˅ɟڂǵڂ̵̿́ʽɟɂͮʡ́˱ڂɎʡ̿ɟɂͮˍΰնڂȻͽͮڂ΢ɟڂɂǵ˱ڂͮʎ̿́΢ ɟΫɂɟ̵ͮʡ́˱͝ڂͮ́ڂʡ˱Ɏʡɂǵͮɟڂͮʎǵͮڂ́͝˪ɟͮʎʡ˱ʄڂ΢ɟ˱ͮڂ΢̿́˱ʄձ ĩɟΫͮհڂɂ́˪˪ǵ˱ɎڂȻͽ͝͝ɟ͝ڂǵˍ́͝ڂ͝ͽ̵̵́̿ͮڂ˪ʡɎɎˍɟ΢ǵ̿ɟձڂġʡɎɎˍɟ΢ǵ̿ɟڂǵˍˍ́΢͝ڂͽ͝ ͮ́ڂʎ́́˅ڂʡ˱ͮ́ڂͮʎɟڂɂ́˪˪ǵ˱ɎڂȻͽ͝ڂɿˍ́΢ڂǵ˱ɎڂǵɎɎڂǵˍˍڂ˅ʡ˱Ɏڂ́ɿڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰձڂ́̿ ɟΫǵ˪̵ˍɟհڂΰ́ͽڂɂ́ͽˍɎڂˍ́ʄڂɟΞɟ̿ΰڂɂ́˪˪ǵ˱Ɏڂͮʎǵͮ՟͝ڂɎʡ̵͝ǵͮɂʎɟɎձڂƉͽɂʎڂǵ ˪ʡɎɎˍɟ΢ǵ̿ɟڂ΢́ͽˍɎڂˍ́́˅ڂ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟڂͮʎʡ͝մ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ԆԋԐ ɎɎʡ˱ʄڂǵڂ˪ʡɎɎˍɟ΢ǵ̿ɟڂͮ́ڂͮʎɟڂɂ́˪˪ǵ˱ɎڂȻͽ͝ڂ͝ʎ́ͽˍɎڂȻɟڂɎ́˱ɟڂ΢ʎɟ˱ ̿ɟʄʡͮ͝ɟ̿ʡ˱ʄڂʡͮڂʡ˱ڂͮʎɟڂɎɟ̵ɟ˱Ɏɟ˱ɂΰڂɂ́˱ͮǵʡ˱ɟ̿մ ˱́ͮʎɟ̿հڂ˪́̿ɟڂɂ́˪̵ˍɟΫڂ˪ʡɎɎˍɟ΢ǵ̿ɟڂʡ͝ڂ̵̿́ΞʡɎɟɎڂȻΰڂͮʎɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄ ̵ǵɂ˅ǵʄɟմڂͮʎɟڂ ձڂƗʎʡ͝ڂ́˱ɟڂ΢ʡˍˍڂ̿ɟͮ̿ΰڂǵ˱ΰڂɿǵʡˍɟɎڂɂ́˪˪ǵ˱Ɏڂǵ ʄʡΞɟ˱ڂǵ˪́ͽ˱ͮڂ́ɿڂͮʡ˪ɟ͝ڂȻɟɿ́̿ɟڂ̵ɟ̿˪ǵ˱ɟ˱ͮˍΰڂɿǵʡˍʡ˱ʄڂʡͮձڂƗʎʡ͝ڂʡ͝ڂɟ̵͝ɟɂʡǵˍˍΰ ͽ͝ɟɿͽˍڂʡɿڂͮʎɟ̿ɟ՟͝ڂǵڂʎʡʄʎڂɂʎǵ˱ɂɟڂ́ɿڂɂ́˱ɂͽ̿̿ɟ˱ͮڂ̿ɟ̻ͽɟͮ͝͝ڂʎǵ̵̵ɟ˱ʡ˱ʄڂͮ́ڂͮʎɟ ͝ǵ˪ɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ˱ͮ͝ǵ˱ɂɟձ Ä˪ǵʄʡ˱ɟڂͮʎǵͮڂ́ͽ̿ڂɂǵ̿ͮڂɂ́ͽˍɎڂȻɟڂǵˍͮɟ̿ɟɎڂȻΰڂ˪ͽˍͮʡ̵ˍɟڂ̵ɟ̵́ˍɟڂǵͮڂͮʎɟڂ͝ǵ˪ɟ ͮʡ˪ɟձڂǆɟڂ˱ɟɟɎڂͮ́ڂ˪ǵ˅ɟڂ͝ͽ̿ɟڂͮʎǵͮڂ̵́ɟ̿ǵͮʡ́˱͝ڂ́˱ڂ́ͽ̿ڂɂǵ̿ͮڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ ǵ̿ɟڂ̵ɟ̿ɿ́̿˪ɟɎڂʡ˱ڂ͝ΰ˱ɂհڂ́ͮʎɟ̿΢ʡ͝ɟհڂ́ͽ̿ڂɂʎ̿́˱́ˍ́ʄʡɂǵˍڂɟΞɟ˱ͮڂˍ́ʄڂ˪ʡʄʎͮ Ȼɟɂ́˪ɟڂɂ́̿̿ͽ̵ͮɟɎձڂƉ́ڂ΢ʎǵͮڂʎǵ̵̵ɟ˱͝ڂʡɿڂͮ΢́ڂ̵ɟ̵́ˍɟڂ΢ǵ˱ͮڂͮ́ڂ˪ǵ˅ɟڂǵ ɂʎǵ˱ʄɟڂͮ́ڂͮʎʡ͝ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵͮڂͮʎɟڂ͝ǵ˪ɟڂͮʡ˪ɟԬ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ Ԇԍԅ ǆɟˍˍհڂ́˱ɟڂ́ɿڂͮʎɟڂɂ́˪˪ǵ˱Ɏ͝ڂ΢ʡˍˍڂɿǵʡˍڂȻɟɂǵͽ͝ɟڂͮʎɟڂ̵ǵɂ˅ǵʄɟڂʄͽǵ̿Ɏ͝ڂǵʄǵʡ˱ͮ͝ ͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂ̿ǵɂɟڂɂ́˱Ɏʡͮʡ́˱͝ձڂ@ͽͮڂ˱́΢ڂ΢ʎǵͮԬڂǓ́ͽڂ̵̿́ȻǵȻˍΰڂ΢ǵ˱ͮڂͮ́ڂ̿ɟͮ̿ΰ ͮʎɟڂɿǵʡˍɟɎڂɂ́˪˪ǵ˱ɎڂȻɟɂǵͽ͝ɟڂɂʎǵ˱ɂɟ͝ڂǵ̿ɟڂʎʡʄʎڂʡͮ՟ˍˍڂ͝ͽɂɂɟɟɎհڂɟΞɟ˱ڂ΢ʡͮʎڂͮʎɟ ɂʎǵ˱ʄɟ͝ڂ˪ǵɎɟڂͮ́ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂȻΰڂͮʎɟڂ̵̿ɟΞʡ́ͽ͝ڂɂ́˪˪ǵ˱ɎձڂƉ́ڂ΢ɟڂ΢ǵ˱ͮڂͮ́ ̿ɟՈ̿ɟͮ̿ʡɟΞɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂԲͮ́ڂʎǵΞɟڂͮʎɟڂ˪́ͮ͝ڂͽ̵Ոͮ́ՈɎǵͮɟڂΞɟ̿͝ʡ́˱Գڂǵ˱Ɏ Ɏʡ̵͝ǵͮɂʎڂͮʎɟڂɿǵʡˍɟɎڂɂ́˪˪ǵ˱Ɏڂ́˱ɂɟڂ˪́̿ɟձ Ɨʎʡ͝ڂʡ͝ڂ΢ʎǵͮڂͮʎɟڂ ڂɎ́ɟ͝ڂɿ́̿ڂΰ́ͽڂȻɟʎʡ˱Ɏڂͮʎɟڂ͝ɂɟ˱ɟ͝ձڂÄͮ՟͝ڂǵ Ξɟ̿ΰڂ͝ʡ˪̵ˍɟڂǵ̵̵̿́ǵɂʎڂͮ́ڂʎǵ˱Ɏˍʡ˱ʄڂɂ́˱ɂͽ̿̿ɟ˱ɂΰڂɂ́˱ɿˍʡɂͮ͝հڂȻͽͮڂʡ˱ڂ˪ǵ˱ΰ ɂǵ͝ɟ͝ڂǵˍ́͝ڂɟɿɿɟɂͮʡΞɟձ ćͽͮ͝ڂˍʡ˅ɟڂɟΞɟ˱ͮ͝հڂɂ́˪˪ǵ˱Ɏ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ڂ͝ʎ́ͽˍɎ˱՟ͮڂȻɟڂͮɟͮ͝ɟɎڂʡɿڂͮʎɟΰڂ́˱ˍΰ ɂ́˱ͮǵʡ˱ڂɎǵͮǵձڂ ǵ˱Ɏˍɟ̿͝ڂ́ɿڂɂ́ͽ̿͝ɟڂ͝ʎ́ͽˍɎհڂǵ˱ɎڂʎǵΞʡ˱ʄڂǵڂɂ́˪˪ǵ˱ɎڂȻͽ͝ ǵˍˍ́΢͝ڂ́͝˪ɟڂͮɟͮ͝͝ڂͮ́ڂȻɟڂ͝ʡ˪̵ˍʡɿʡɟɎձ Ä˪ǵʄʡ˱ɟڂǵڂɂ́˪̵ˍɟΫڂ̵̿́ɂɟ͝͝ڂͮʎǵͮڂɂ́˱͝ʡͮ͝͝ڂ́ɿڂ͝ɟΞɟ̿ǵˍڂɂ́˪˪ǵ˱Ɏ͝ձڂǓ́ͽ ΢́ͽˍɎڂͮɟͮ͝ڂɟǵɂʎڂɂ́˪˪ǵ˱Ɏڂʎǵ˱Ɏˍɟ̿ڂʡ˱ɎʡΞʡɎͽǵˍˍΰհڂȻͽͮڂΰ́ͽ՟Ɏڂǵˍ́͝ڂ΢ǵ˱ͮڂͮ́ ˅˱́΢ڂ΢ʎɟͮʎɟ̿ڂǵˍˍڂɂ́˪˪ǵ˱Ɏ͝ڂǵ̿ɟڂͮ̿ʡʄʄɟ̿ɟɎڂʡ˱ڂͮʎɟڂ̿ʡʄʎͮڂ́̿Ɏɟ̿ձڂǆʡͮʎڂͮʎɟ ɂ́˪˪ǵ˱ɎڂȻͽ͝հڂΰ́ͽڂʎǵΞɟڂ́˱ɟڂɂɟ˱ͮ̿ǵˍڂ̵ˍǵɂɟڂ΢ʎɟ̿ɟڂǵˍˍڂɂ́˪˪ǵ˱Ɏ͝ڂǵ̿̿ʡΞɟհ ǵ˱Ɏڂͮʎͽ͝ڂǵڂ̵ˍǵɂɟڂ΢ʎɟ̿ɟڂΰ́ͽڂɂǵ˱ڂǵ͝͝ɟ̿ͮڂ΢ʎʡɂʎڂɂ́˪˪ǵ˱Ɏ͝ڂ΢ɟ̿ɟڂͮ̿ʡʄʄɟ̿ɟɎ ǵ˱Ɏڂ΢ʎʡɂʎڂ΢ɟ̿ɟڂ˱́ͮձ


ԆԉձڂƗʎɟڂH́˪˪ǵ˱Ɏڂ@ͽ͝ ԆԍԆ Äͮڂʡ͝ڂ̵́͝͝ʡȻˍɟڂͮʎǵͮڂɂ́˪˪ǵ˱ɎڂȻͽ͝ɟ͝ڂǵ̿ɟڂ́Ξɟ̿˅ʡˍˍڂɿ́̿ڂΰ́ͽ̿ڂ̵̿́ʽɟɂͮձڂÄɿڂΰ́ͽ՟̿ɟ ΢́̿˅ʡ˱ʄڂʡ˱ڂǵڂ˪́˱́ˍʡͮʎʡɂڂ̵̿́ʽɟɂͮհڂͮʎɟ̿ɟ՟͝ڂˍʡͮͮˍɟڂǵɎɎɟɎڂΞǵˍͽɟڂͮ́ڂʄǵʡ˱ձڂˍ́͝հ ˅ɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂͮʎǵͮڂͮʎɟ̿ɟ՟͝ڂǵڂɂ́ͮ͝ڂͮ́ڂͽ͝ʡ˱ʄڂɂ́˪˪ǵ˱Ɏ͝մڂͮʎɟ̿ɟڂǵ̿ɟڂ˪́̿ɟ ɂˍǵ͝͝ɟ͝ڂǵ˱Ɏڂ˪́̿ɟڂʡ˱Ɏʡ̿ɟɂͮ˱ɟ͝͝ձڂ́̿ڂ́͝˪ɟڂ̵̿́ʽɟɂͮ͝հڂͮʎʡ͝ڂɂ́ͮ͝ڂʡ͝ڂ΢ǵ̿̿ǵ˱ͮɟɎհ Ȼͽͮڂ˱́ͮڂɿ́̿ڂǵˍˍձ Ǔ́ͽڂɂ́ͽˍɎհڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂʎǵΞɟڂǵڂͮɟͮ͝ʡ˱ʄڂɂ́˪˪ǵ˱ɎڂȻͽ͝ڂͮʎǵͮڂ˱́ͮڂ́˱ˍΰ Ɏʡ̵͝ǵͮɂʎɟ͝ڂͮʎɟ˪ڂȻͽͮڂǵˍ́͝ڂ˅ɟɟ̵͝ڂǵڂˍ́ʄڂ́ɿڂǵˍˍڂͮʎɟڂɂ́˪˪ǵ˱Ɏ͝ڂͮʎǵͮڂ̵ǵ͝͝ɟɎڂʡ˱ ́̿Ɏɟ̿ձڂǓ́ͽڂɂ́ͽˍɎڂ̿ɟǵɎڂͮʎǵͮڂˍ́ʄڂԲʡͮڂɂ́ͽˍɎڂȻɟڂǵ˱ڂǵ̿̿ǵΰڂ́ɿڂɂ́˪˪ǵ˱Ɏڂ˱ǵ˪ɟ͝Գ ǵ˱Ɏڂ˪ǵ˅ɟڂǵ͝͝ɟ̿ͮʡ́˱͝ڂȻǵ͝ɟɎڂ́˱ڂʡͮձ


ԆԊձڂHŻżƉ Ԇԍԇ ǆɟ՟Ξɟڂǵ̿̿ʡΞɟɎڂǵͮڂͮʎɟڂɂʎǵ̵ͮɟ̿ڂ΢ʎɟ̿ɟڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɎʡ͝ɂͽ͝͝ڂͮʎʡ͝ڂ̵ɟɂͽˍʡǵ̿ ͮɟ̿˪ڂ˪ǵ˱ΰڂʎǵΞɟڂ̵̿́ȻǵȻˍΰڂʎɟǵ̿Ɏڂ́ɿմڂHŻżƉձڂHŻżƉڂͮ͝ǵ˱Ɏ͝ڂɿ́̿ڂɂ́˪˪ǵ˱ɎՈ ̻ͽɟ̿ΰڂ̿ɟ̵́͝˱͝ʡȻʡˍʡͮΰڂ͝ɟʄ̿ɟʄǵͮʡ́˱ձڂÄͮ՟͝ڂǵڂͮɟ̿˪ڂͮʎǵͮڂ˪ǵ˱ΰڂͮʎʡ˱˅ڂ́ɿڂǵ͝ڂΞɟ̿ΰ ɂ́˪̵ˍɟΫհڂȻͽͮڂ΢ɟ՟ΞɟڂǵɂͮͽǵˍˍΰڂȻɟɟ˱ڂɎ́ʡ˱ʄڂHŻżƉڂǵˍˍڂǵˍ́˱ʄڂͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ Ȼ́́˅ձ ̿ɟʄڂǓ́ͽ˱ʄڂɿʡ̿ͮ͝ڂɂǵ˪ɟڂͽ̵ڂ΢ʡͮʎڂͮʎɟڂͮɟ̿˪ڂHŻżƉڂǵ˱Ɏڂʎǵ͝ڂ́ɿͮɟ˱ڂ͝ǵʡɎڂͮʎǵͮڂΰ́ͽ ɂǵ˱՟ͮڂɎ́ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ΢ʡͮʎ́ͽͮڂʡͮڂԲʎ̵ͮͮ͝մՄՄ΢΢΢ձΰ́ͽͮͽȻɟձɂ́˪Մ΢ǵͮɂʎԬ Ξֆć ˅ǵƉʎ́ΰĩ͝Գձڂġ́̿ɟڂ̵̿ɟɂʡ͝ɟˍΰհڂʡ˱ڂɿǵɂͮհڂʎɟڂ͝ǵΰ͝ڂͮʎǵͮڂΰ́ͽڂɂǵ˱ڂɎ́ڂHŻżƉ ΢ʡͮʎ́ͽͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂȻͽͮڂ˱́ͮڂͮʎɟڂ́ͮʎɟ̿ڂ΢ǵΰڂǵ̿́ͽ˱Ɏձ Ėɟͮ՟͝ڂˍ́́˅ڂǵͮڂʡͮ͝ڂ˱ǵ˪ɟڂɿ́̿ڂǵڂ˪́˪ɟ˱ͮհڂգɂ́˪˪ǵ˱ɎՈ̻ͽɟ̿ΰڂ̿ɟ̵́͝˱͝ʡȻʡˍʡͮΰ ͝ɟʄ̿ɟʄǵͮʡ́˱դձڂÄ˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝մڂHŻżƉڂʡ͝ڂǵȻ́ͽͮڂ͝ɟʄ̿ɟʄǵͮʡ˱ʄڂԲ́̿ڂ͝ɟ̵ǵ̿ǵͮʡ˱ʄԳ ͮʎɟڂ̿ɟ̵́͝˱͝ʡȻʡˍʡͮʡɟ͝ڂ́ɿڂɂ́˪˪ǵ˱Ɏ͝ڂǵ˱Ɏڂ̻ͽɟ̿ʡɟ͝ڂʡ˱ͮ́ڂͮ΢́ձڂǆɟ՟Ξɟڂ͝ɟɟ˱ڂͮʎǵͮ ɂ́˪˪ǵ˱Ɏ͝ڂǵ˱Ɏڂǵɂͮʡ́˱͝ڂǵ̿ɟڂǵˍˍڂǵȻ́ͽͮڂ˪ǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂͮʎɟڂ͝ΰͮ͝ɟ˪հڂ΢ʎʡˍɟ ̵̿́ʽɟɂͮʡ́˱͝ڂǵ˱ɎڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝ڂǵ̿ɟڂǵȻ́ͽͮڂ̵̿ɟ͝ɟ˱ͮʡ˱ʄڂɎǵͮǵڂɿ̿́˪ڂͮʎɟڂ͝ΰͮ͝ɟ˪ ͮ́ڂͽ͝ɟ̿͝ձڂƗʎɟڂգɂ́˪˪ǵ˱Ɏդڂ̵ǵ̿ͮڂ́ɿڂHŻżƉڂ̿ɟɿɟ̿͝ڂͮ́ڂͮʎɟڂ΢̿ʡͮɟڂ͝ʡɎɟڂ́ɿڂ́ͽ̿ ǵ̵̵ˍʡɂǵͮʡ́˱ڂՈڂͮʎɟڂɂ́Ɏɟڂͮʎǵͮڂ˪ǵ˅ɟ͝ڂɎɟɂʡ͝ʡ́˱͝ڂǵ˱Ɏڂ̵ɟ̿͝ʡͮ͝͝ڂɎǵͮǵնڂ΢ʎʡˍɟڂͮʎɟ գ̻ͽɟ̿ΰդڂ̵ǵ̿ͮڂ̿ɟɿɟ̿͝ڂͮ́ڂͮʎɟڂ̿ɟǵɎڂ͝ʡɎɟڂՈڂͮʎɟڂɂ́Ɏɟڂͮʎǵͮڂʡ˱ͮɟ̵̿̿ɟͮ͝ڂɎǵͮǵڂǵ˱Ɏ ͮ͝ǵͮɟڂʡ˱ڂ΢ǵΰ͝ڂͮʎǵͮڂ˪ǵ˅ɟ͝ڂʡͮڂǵɂɂɟ͝͝ʡȻˍɟڂͮ́ڂͮʎɟڂͽ͝ɟ̿ձڂ ɟ̿ɟ՟͝ڂ́΢ˍɟ̿՟͝ Ɏɟɿʡ˱ʡͮʡ́˱մ ͮڂʡͮ͝ڂʎɟǵ̿ͮڂʡ͝ڂͮʎɟڂ˱́ͮʡ́˱ڂͮʎǵͮڂΰ́ͽڂɂǵ˱ڂͽ͝ɟڂǵڂɎʡɿɿɟ̿ɟ˱ͮڂ˪́Ɏɟˍڂͮ́ڂͽ̵Ɏǵͮɟ ʡ˱ɿ́̿˪ǵͮʡ́˱ڂͮʎǵ˱ڂͮʎɟڂ˪́Ɏɟˍڂΰ́ͽڂͽ͝ɟڂͮ́ڂ̿ɟǵɎڂʡ˱ɿ́̿˪ǵͮʡ́˱ձ


ԆԊձڂHŻżƉ Ԇԍԉ Äڂɿʡ˱Ɏڂͮʎǵͮڂͽ͝ʡ˱ʄڂͮɟ̿˪͝ڂˍʡ˅ɟڂգ̿ɟǵɎʡ˱ʄդڂǵ˱Ɏڂգ΢̿ʡͮʡ˱ʄդڂΞɟ̿ΰڂ˪ͽɂʎڂɂˍǵ̿ʡɿΰڂ΢ʎǵͮ ͮʎɟڂ̵ǵͮͮɟ̿˱ڂʡ͝ڂǵȻ́ͽͮմڂ͝ɟ̵ǵ̿ǵͮʡ˱ʄڂɂ́Ɏɟڂͮʎǵͮڂ΢̿ʡͮɟ͝ڂɎǵͮǵڂɿ̿́˪ڂɂ́Ɏɟڂͮʎǵͮ ̿ɟǵɎ͝ڂɎǵͮǵձڂHŻżƉڂɂˍǵʡ˪͝ڂͮʎɟ̿ɟڂǵ̿ɟڂȻɟ˱ɟɿʡͮ͝ڂɿ́̿ڂɎ́ʡ˱ʄڂ́͝հڂ́͝ڂˍɟͮ՟͝ڂͮǵ˅ɟڂǵ ɂˍ́͝ɟ̿ڂˍ́́˅ձ H́˱͝ʡɎɟ̿ʡ˱ʄڂɟΞɟ̿ΰͮʎʡ˱ʄڂ΢ɟ՟ΞɟڂɎʡ͝ɂͽ͝͝ɟɎڂʡ˱ڂͮʎʡ͝ڂȻ́́˅ڂͽ̵ڂͽ˱ͮʡˍڂ˱́΢ڂ͝ʎ́΢͝ ͮʎǵͮڂ̿ɟʄڂʡ͝ڂ̿ʡʄʎͮմڂΰ́ͽڂɂǵ˱˱́ͮڂɂ̿ɟǵͮɟڂǵ˱ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂǵ̵̵ˍʡɂǵͮʡ́˱ڂ΢ʡͮʎ́ͽͮ HŻżƉնڂ͝ɟ̵ǵ̿ǵͮʡ˱ʄڂ΢̿ʡͮɟ͝ڂԲͮ́̿͝ʡ˱ʄڂɟΞɟ˱ͮ͝Գڂɿ̿́˪ڂ̿ɟǵɎ͝ڂԲ̵̿́ʽɟɂͮʡ́˱͝Գڂʡ͝ڂ́˱ɟ ́ɿڂͮʎɟڂɂ́̿ɟڂ̵̿ʡ˱ɂʡ̵ˍɟ͝ڂ́ɿڂǵ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ڂ͝ΰͮ͝ɟ˪ձ ˱Ɏڂ΢ʎʡˍɟڂͮʎɟ̿ɟ՟͝ڂ˱́ڂɂʎ́ʡɂɟڂǵȻ́ͽͮڂͽ͝ʡ˱ʄڂHŻżƉڂ́̿ڂ˱́ͮڂʡ˱ڂɟΞɟ˱ͮՈɎ̿ʡΞɟ˱ ͝ΰͮ͝ɟ˪͝հڂʡͮ՟͝ڂʄ́́Ɏڂͮ́ڂ˅˱́΢ڂͮʎɟڂǵɎΞǵ˱ͮǵʄɟ͝ڂʡͮڂ́ɿɿɟ̿͝ձڂĖɟͮ՟͝ڂɂ́˪̵ǵ̿ɟڂHŻżƉ ͮ́ڂʎ́΢ڂĖǵ̿ǵΞɟˍڂ˪́Ɏɟˍ͝ڂ΢́̿˅մڂǵڂ˪́Ɏɟˍڂ̿ɟ̵̿ɟ͝ɟ˱ͮ͝ڂɎǵͮǵڂɿ̿́˪ڂǵڂɎǵͮǵȻǵ͝ɟ ǵ˱Ɏڂǵˍ́͝ڂɟΫ̵́͝ɟ͝ڂǵڂ̿ʡɂʎڂ̻ͽɟ̿ΰڂȻͽʡˍɎɟ̿ڂŴÄձڂġǵ˱ΰڂĖǵ̿ǵΞɟˍڂɎɟΞɟˍ̵́ɟ̿͝ڂ΢ʡˍˍ ʄ́ڂ́˱ɟڂͮ͝ɟ̵ڂɿͽ̿ͮʎɟ̿ڂͮʎ́ͽʄʎڂǵ˱ɎڂǵɎɎڂǵɿɿ́̿Ɏǵ˱ɂɟڂ˪ɟͮʎ́Ɏ͝ڂ́˱ڂ˪́Ɏɟˍ͝ڂͮ́ ˪ǵ˅ɟڂͮʎɟ˪ڂɟǵ͝ʡɟ̿ڂͮ́ڂ΢́̿˅ڂ΢ʡͮʎմڂ ڂ́̿ڂ ձڂǆʎʡˍɟڂ͝ͽɂʎڂǵ˱ڂǵ̵̵̿́ǵɂʎڂ˪ʡʄʎͮڂ΢́̿˅ڂʡ˱ڂ͝˪ǵˍˍڂ̵̿́ʽɟɂͮ͝հ ʡͮڂɂ́ͽˍɎڂ̻ͽʡɂ˅ˍΰڂʄɟͮڂ́ͽͮڂ́ɿڂʎǵ˱Ɏձڂġ́Ɏɟˍڂɂˍǵ͝͝ɟ͝ڂɂ́ͽˍɎմ ʄ̿́΢ڂͮ́ڂʎͽ˱Ɏ̿ɟɎ͝ڂ́ɿڂˍʡ˱ɟ͝ڂ́ɿڂɂ́Ɏɟն ɂ́˪Ȼʡ˱ɟڂȻ́ͮʎڂ̿ɟǵɎڂǵ˱Ɏڂ΢̿ʡͮɟڂ̵́ɟ̿ǵͮʡ́˱͝ն ˍɟǵɎڂͮ́ڂɂ́˪̵ˍɟΫڂ̿ɟˍǵͮʡ́˱͝ڂǵ˱Ɏڂ͝ʡɎɟڂɟɿɿɟɂͮ͝ڂȻɟͮ΢ɟɟ˱ڂͮʎɟ˪հڂǵ˱Ɏ ̿ɟ͝ͽˍͮڂʡ˱ڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟڂʡ͝͝ͽɟ͝ڂȻɟɂǵͽ͝ɟڂ́ɿڂ˱ɟͮ͝ɟɎڂ̿ɟˍǵͮʡ́˱͝հڂǵ˱Ɏڂ˪́̿ɟձ ÄڂȻɟʄǵ˱ڂͮ́ڂǵ̵̵̿ɟɂʡǵͮɟڂͮʎɟڂ̵́΢ɟ̿ڂ́ɿڂHŻżƉڂ΢ʎɟ˱ڂÄڂͽ˱Ɏɟ̿ͮ́́͝Ɏڂͮʎǵͮڂͮʎɟ̿ɟ ͝ʎ́ͽˍɎ˱՟ͮڂȻɟڂǵڂ́˱ɟՈͮ́Ո́˱ɟڂ˪ǵ̵̵ʡ˱ʄڂȻɟͮ΢ɟɟ˱ڂͮʎɟڂ΢̿ʡͮɟڂ˪́Ɏɟˍڂǵ˱Ɏڂͮʎɟ ̿ɟǵɎڂ˪́Ɏɟˍձڂľ˱ڂͮʎɟڂ΢̿ʡͮɟڂ͝ʡɎɟհڂ΢ɟڂʎǵΞɟڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂ́̿ʡʄʡ˱ǵͮɟڂɿ̿́˪ڂ́˱ɟ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂɿ́̿ڂɟΫǵ˪̵ˍɟڂͮʎɟڂɟΞɟ˱ͮ͝ڂ̿ɟˍǵͮɟɎڂͮ́ڂͮʎɟڂɂǵ̿ͮնڂȻͽͮڂ΢ɟڂɂǵ˱ ʎǵΞɟڂ͝ɟΞɟ̿ǵˍڂɎʡɿɿɟ̿ɟ˱ͮڂ̵̿́ʽɟɂͮʡ́˱͝ڂ́ɿڂͮʎ́͝ɟڂɂǵ̿ͮڂɟΞɟ˱ͮ͝հڂǵ͝ڂ΢ɟˍˍڂǵ͝ ̵̿́ʽɟɂͮʡ́˱͝ڂ̵͝ǵ˱˱ʡ˱ʄڂ͝ɟΞɟ̿ǵˍڂɎʡɿɿɟ̿ɟ˱ͮڂǵʄʄ̿ɟʄǵͮɟ͝ձ Վ Վ Վ Վ


ԆԊձڂHŻżƉ ԆԍԊ ǆɟڂǵˍ̿ɟǵɎΰڂ˅˱́΢ڂǵȻ́ͽͮڂ́˱ɟڂ̵̿́ʽɟɂͮʡ́˱մڂǵڂͮǵȻˍɟڂͮʎǵͮڂ˅ɟɟ̵͝ڂͮ̿ǵɂ˅ڂ́ɿڂͮʎɟ ɂǵ̿ͮڂǵ˱Ɏڂʡͮ͝ڂʡͮɟ˪͝ڂ́͝ڂͮʎǵͮڂɂͽͮ́͝˪ɟ̿͝ڂɂǵ˱ڂ͝ɟɟڂͮʎɟʡ̿ڂɂǵ̿ͮڂΞʡǵڂǵڂ΢ɟȻ ʡ˱ͮɟ̿ɿǵɂɟձڂ@ͽͮڂ΢ʎǵͮڂʡɿڂ΢ɟڂǵˍ́͝ڂ˱ɟɟɎڂǵ˱ڂǵɎ˪ʡ˱ڂ̵ǵ˱ɟˍڂ͝ʎ́΢ʡ˱ʄڂ̿ɟ̵́̿ͮ͝ڂǵȻ́ͽͮ ʎ́΢ڂ˪ǵ˱ΰڂɂǵ̿ͮ͝ڂ΢ɟ̿ɟڂɂʎɟɂ˅ɟɎڂ́ͽͮڂ̵ɟ̿ڂɎǵΰհڂͮ́ʄɟͮʎɟ̿ڂ΢ʡͮʎڂͮʎɟʡ̿ڂͮ́ͮǵˍ ΞǵˍͽɟԬڂƉʎ́ͽˍɎڂ΢ɟڂǵʄʄ̿ɟʄǵͮɟڂǵˍˍڂɟΫʡͮ͝ʡ˱ʄڂɂǵ̿ͮ͝ڂǵͮڂ̿ͽ˱ͮʡ˪ɟڂʡ˱ͮ́ڂǵڂɎǵͮǵڂ͝ɟͮԬ ĩ́մڂ΢ɟڂɂǵ˱ڂ˪ǵ˅ɟڂǵڂ˱ɟ΢ڂ ڂ̵̿́ʽɟɂͮʡ́˱ڂ́̿ڂͽ͝ɟڂǵ˱ڂɟΞɟ˱ͮ ̻ͽɟ̿ΰڂǵ˱Ɏڂ̿ɟ̵ˍǵΰڂǵˍˍڂ̵̿ɟΞʡ́ͽ͝ڂɟΞɟ˱ͮ͝ڂ́˱ڂʡͮձ ǆʎǵͮڂʡɿڂΰ́ͽڂ˱ɟɟɎɟɎڂǵڂΞɟ̿ΰڂ̵ɟ̿ɿ́̿˪ǵ˱ͮڂ͝ɟǵ̿ɂʎڂʡ˱ɎɟΫڂ́˱ڂǵˍˍڂΰ́ͽ̿ڂ̵̿́Ɏͽɂͮ͝Ԭ ˱ڂʡ˱ͮɟʄ̿ǵͮʡ́˱ڂ΢ʡͮʎհڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂˍʄ́ˍʡǵڂ́̿ڂ^ˍǵͮ͝ʡɂƉɟǵ̿ɂʎڂɂ́ͽˍɎڂȻɟ ǵ˱́ͮʎɟ̿ڂ̵̿́ʽɟɂͮʡ́˱հڂɟ̵͝ɟɂʡǵˍˍΰڂɿ́̿ڂͮʎǵͮڂʄ́ǵˍձڂƉͽɂʎڂǵڂ̵̿́ʽɟɂͮʡ́˱ڂɎ́ɟ͝˱՟ͮڂˍʡΞɟ ʡ˱ڂΰ́ͽ̿ڂɎǵͮǵȻǵ͝ɟհڂȻͽͮڂͮ͝ʡˍˍհڂʡͮ՟͝ڂ́˱ɟڂʡ˱ͮɟ̵̿̿ɟͮǵͮʡ́˱ڂ́ɿڂͮʎɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ڂǵ˱Ɏ ́˱ɟڂ̿ɟǵɎՈ˪́Ɏɟˍڂǵ˪́˱ʄͮ͝ڂ˪ǵ˱ΰձ ƗʎɟڂȻɟͮ͝ڂ̵ǵ̿ͮڂʡ͝ڂͮʎǵͮڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂǵɎɎڂͮ́ڂͮʎɟڂ̿ɟǵɎڂ͝ʡɎɟڂɂǵ˱ ȻɟڂɎ́˱ɟڂ΢ʡͮʎ́ͽͮڂǵ˱ΰڂȻ̿ɟǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝մڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂǵ̿ɟڂͮʎɟڂ́͝ͽ̿ɂɟڂ́ɿ ͮ̿ͽͮʎڂ́ɿڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʎǵΞɟڂȻɟɟ˱ڂͮ́̿͝ɟɎڂǵˍˍڂǵˍ́˱ʄձڂǆɟ՟̿ɟڂ́˱ˍΰڂ˪ǵ˅ʡ˱ʄڂ˱ɟ΢ ʡ˱ͮɟ̵̿̿ɟͮǵͮʡ́˱͝ڂ́ɿڂͮʎ́͝ɟڂɟΞɟ˱ͮ͝ڂǵɿͮɟ̿ڂͮʎɟڂɿǵɂͮձ ˱́ͮʎɟ̿ڂ̻ͽɟͮ͝ʡ́˱ڂͮʎǵͮڂɎɟΞɟˍ̵́ɟ̿͝ڂ́ɿͮɟ˱ڂͮ̿͝ͽʄʄˍɟڂ΢ʡͮʎڂʡ͝ڂ΢ʎɟͮʎɟ̿ڂͮʎɟڂ΢̿ʡͮɟ ͝ʡɎɟڂʡ͝ڂǵˍˍ́΢ɟɎڂͮ́ڂͽ͝ɟڂɎǵͮǵڂɿ̿́˪ڂͮʎɟڂ̿ɟǵɎڂ͝ʡɎɟڂͮ́ڂ˪ǵ˅ɟڂɎɟɂʡ͝ʡ́˱͝ڂ́˱ձڂ́̿ ɟΫǵ˪̵ˍɟմڂɂǵ˱ڂͮʎɟڂɂǵ̿ͮڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͽ͝ɟڂǵڂ̵̿́ʽɟɂͮʡ́˱ڂͮ́ڂɎɟͮɟ̿˪ʡ˱ɟ ΢ʎɟͮʎɟ̿ڂǵ˱ڂ̵́ɟ̿ǵͮʡ́˱ڂʡ͝ڂǵˍˍ́΢ɟɎڂ́̿ڂ˱́ͮԬ ͝ڂ΢ɟ՟Ξɟڂ͝ɟɟ˱հڂͮʎɟڂ̵́΢ɟ̿ڂ́ɿڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂˍʡɟ͝ڂʡ˱ڂͮʎǵͮڂʡͮ͝ڂʡ˱ͮɟ̿˱ǵˍڂͮ͝ǵͮɟ ʡ͝ڂ̿ɟɂ́˱ͮ͝ʡͮͽͮɟɎڂɿ̿́˪ڂɟΞɟ˱ͮ͝ڂǵͮڂ̿ͽ˱ͮʡ˪ɟձڂ@ͽͮڂͮʎɟ̿ɟڂɂǵ˱ڂȻɟڂɂǵ͝ɟ͝ڂ΢ʎɟ̿ɟڂʡͮ ɿɟɟˍ͝ڂˍʡ˅ɟڂΰ́ͽ՟̿ɟڂʽͽͮ͝ڂɂ̵́ΰʡ˱ʄڂͮʎɟڂ͝ǵ˪ɟڂɎǵͮǵڂͮ̿͝ͽɂͮͽ̿ɟڂΰ́ͽڂǵˍ̿ɟǵɎΰڂʎǵɎڂǵ͝ڂǵ ̿ɟǵɎՈ˪́Ɏɟˍڂʡ˱ڂ́̿Ɏɟ̿ڂͮ́ڂȻͽʡˍɎڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂʡ˱ͮɟ̿˱ǵˍڂͮ͝ǵͮɟձ


ԆԊձڂHŻżƉ Ԇԍԋ Ɖ́˪ɟڂ̵ɟ̵́ˍɟڂɂˍǵʡ˪ڂͮʎǵͮڂͽ͝ʡ˱ʄڂ̿ɟǵɎՈ˪́Ɏɟˍ͝ڂʡ˱ڂͮʎɟڂ΢̿ʡͮɟڂ͝ʡɎɟڂʡ͝ڂ˱ɟΞɟ̿ ǵˍˍ́΢ɟɎձڂÄ՟Ɏڂ͝ǵΰڂͮʎɟڂǵ˱͝΢ɟ̿ڂʡ͝ڂǵڂˍʡͮͮˍɟڂ˪́̿ɟڂ˱ͽǵ˱ɂɟɎհڂͮʎ́ͽʄʎձڂ́̿ڂɟΫǵ˪̵ˍɟմ ʡɿڂΰ́ͽ̿ڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟڂǵˍ΢ǵΰ͝ڂǵڂ͝ΰ˱ɂʎ̿́˱́ͽ͝ڂ̵́ɟ̿ǵͮʡ́˱ڂǵɿͮɟ̿ڂɟΞɟ˱ͮ͝ڂǵ̿ɟ Ɏʡ̵͝ǵͮɂʎɟɎհڂΰ́ͽڂ˅˱́΢ڂɿ́̿ڂ͝ͽ̿ɟڂͮʎǵͮڂ̿ɟǵɎՈ˪́Ɏɟˍ͝ڂɂǵ˱՟ͮڂɂ́˱ͮǵʡ˱ڂ́ͽͮɎǵͮɟɎ ʡ˱ɿ́̿˪ǵͮʡ́˱ձڂƉΰ˱ɂʎ̿́˱́ͽ͝ڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ̿ɟ˱՟ͮڂǵˍ΢ǵΰ͝ڂ̵́͝͝ʡȻˍɟڂͮʎ́ͽʄʎհڂȻͽͮ ɟΞɟ˱ڂͮʎɟ˱հڂͮʎɟ̿ɟڂ˪ʡʄʎͮڂȻɟڂɂǵ͝ɟ͝ڂ΢ʎɟ̿ɟڂʡͮ՟͝ڂȻɟͮͮɟ̿ڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂ́͝˪ɟ ʡ˱ɂ́˱͝ʡͮ͝ɟ˱ɂΰڂʡ͝͝ͽɟ͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂͮ̿ΰʡ˱ʄڂͮ́ڂ˅ɟɟ̵ڂͮ̿ǵɂ˅ڂ́ɿڂǵˍˍڂͮ͝ǵͮɟڂʡ˱ͮɟ̿˱ǵˍˍΰ ʡ˱ڂͮʎɟڂ΢̿ʡͮɟڂ͝ʡɎɟձ ̿ɟʄڂǓ́ͽ˱ʄڂ͝ǵΰ͝ڂͮʎɟڂ͝ǵ˪ɟհڂȻΰڂͮʎɟڂ΢ǵΰմڂͮʎɟ̿ɟڂǵ̿ɟڂɂǵ͝ɟ͝ڂ΢ʎɟ̿ɟڂ̻ͽɟ̿ΰʡ˱ʄ ͮʎɟڂ̿ɟǵɎڂ͝ʡɎɟڂɿ̿́˪ڂͮʎɟڂ΢̿ʡͮɟڂ͝ʡɎɟڂʡ͝ڂ͝ʡ˪̵ˍΰڂ˪ͽɂʎڂɟǵ͝ʡɟ̿նڂʡͮڂɎ́ɟ͝˱՟ͮڂ˪ǵ˅ɟ ͝ɟ˱͝ɟڂͮ́ڂʄɟͮڂʎͽ˱ʄڂͽ̵ڂ́˱ڂʡͮڂʡɿڂΰ́ͽڂ˅˱́΢ڂ΢ʎǵͮڂΰ́ͽ՟̿ɟڂɎ́ʡ˱ʄձ Äͮ՟͝ڂ̻ͽɟͮ͝ʡ́˱͝ڂˍʡ˅ɟڂͮʎɟ͝ɟڂͮʎǵͮڂ͝ɂǵ̿ɟڂɎɟΞɟˍ̵́ɟ̿͝ڂɿ̿́˪ڂͽ͝ʡ˱ʄڂHŻżƉڂǵ˱ɎڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄձڂƗʎɟΰڂɿɟǵ̿ڂͮʎɟڂȻʡʄڂˍʡͮ͝ڂ́ɿڂ̿ͽˍɟ͝ڂͮʎǵͮڂɂ́˪ɟ͝ڂ΢ʡͮʎڂͮʎɟڂ̵ǵͮͮɟ̿˱հڂǵڂˍʡͮ͝ ͮʎǵͮڂ́̿ʡʄʡ˱ǵͮɟɎڂʡ˱ڂˍǵ̿ʄɟڂ̵̿́ʽɟɂͮ͝ڂɿ́̿ڂ̵͝ɟɂʡɿʡɂڂͽ͝ɟڂɂǵ͝ɟ͝ձڂġʡ˱Ɏڂΰ́ͽմڂͮʎʡ͝ڂˍʡͮ͝ ́ɿڂ̿ͽˍɟ͝ڂʡ͝ڂΞɟ̿ΰڂͽ͝ɟɿͽˍڂʡ˱ڂ˪ǵ˱ΰڂɂǵ͝ɟ͝հڂȻͽͮڂΰ́ͽڂ͝ʎ́ͽˍɎڂɂǵ̿ɟɿͽˍˍΰڂɎɟͮɟ̿˪ʡ˱ɟ ΢ʎʡɂʎڂ͝ʎ́ͽˍɎڂȻɟڂͽ͝ɟɎڂ΢ʎɟ̿ɟڂǵ˱Ɏڂ˱́ͮڂʽͽͮ͝ڂȻˍʡ˱Ɏˍΰڂɿ́ˍˍ́΢ڂͮʎɟ˪ձڂż́͝͝ڂƗͽɂ˅ ʎǵ͝ڂ΢̿ʡͮͮɟ˱ڂǵڂʄ̿ɟǵͮڂ̵́ͮ͝ڂ́˱ڂɂ́˪˪́˱ڂ˪ʡ͝ɂ́˱ɂɟ̵ͮʡ́˱͝ڂǵȻ́ͽͮڂɂ́˪˪ǵ˱Ɏ͝ ǵ˱Ɏڂɂ́˪˪ǵ˱ɎڂȻͽ͝ɟ͝ڂ́˱ڂ̿́ͮ͝͝ͽɂ˅ձɂ́˪հڂʡ˱ڂʎʡ͝ڂɂ́˱ɂˍͽ͝ʡ́˱հڂʎɟڂ͝ǵΰ͝մ Äڂʎ̵́ɟڂΰ́ͽ՟̿ɟڂǵ͝ڂɟΫɂʡͮɟɎڂǵ͝ڂÄڂǵ˪ڂǵͮڂͮʎʡ͝ڂ̵́ʡ˱ͮմڂɟΞɟ̿ΰͮʎʡ˱ʄڂ΢ɟ՟ΞɟڂɎʡ͝ɂͽ͝͝ɟɎ ǵȻ́ͽͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʎǵ͝ڂˍɟɎڂͽ͝ڂͮ́ڂɎʡ͝ɂ́Ξɟ̿ڂͮʎǵͮڂ΢ɟ՟ΞɟڂȻɟɟ˱ڂɎ́ʡ˱ʄڂHŻżƉ ǵˍˍڂǵˍ́˱ʄڂǵ˱Ɏڂͮʎǵͮڂʡͮ՟͝ڂǵ˱ڂʡ˱ɂ̿ɟɎʡȻˍΰڂ̵́΢ɟ̿ɿͽˍڂǵ˱ɎڂɿˍɟΫʡȻˍɟڂ΢ǵΰڂͮ́ڂͮ̿͝ͽɂͮͽ̿ɟ ́ͽ̿ڂɂ́Ɏɟձ @ͽͮڂ̿ɟ˪ɟ˪Ȼɟ̿հڂͮʎɟڂ̵́ʡ˱ͮڂʡ͝˱՟ͮڂͮ́ڂɂǵ̿ʄ́ՈɂͽˍͮڂԴղԶհڂʡͮ՟͝ڂͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂͮʎɟ ɂ́˱ͮ̿͝ǵʡ˱ͮ͝ڂǵ˱ɎڂɎɟɂʡ͝ʡ́˱͝ڂͮʎǵͮڂˍɟǵɎڂͮ́ڂԴǵԶڂͮǵɂͮʡɂǵˍڂɂʎ́ʡɂɟձ


ԆԊձڂHŻżƉ Ԇԍԍ ľɿڂɂ́ͽ̿͝ɟհڂǵ͝ڂ΢ʡͮʎڂɟΞɟ̿ΰͮʎʡ˱ʄհڂHŻżƉڂʡ͝˱՟ͮڂͮʎɟڂ́͝ˍͽͮʡ́˱ڂͮ́ڂǵˍˍڂ̵̿́Ȼˍɟ˪͝ձ ǆɟ՟Ξɟڂɟͮ͝ǵȻˍʡ͝ʎɟɎڂͮʎʡ͝ڂʡɎɟǵڂʡ˱ڂͮʎɟڂΞɟ̿ΰڂȻɟʄʡ˱˱ʡ˱ʄڂ́ɿڂͮʎʡ͝ڂȻ́́˅ڂǵ͝ڂ΢ɟˍˍմ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝˱՟ͮڂɿ́̿ڂǵˍˍڂ̵̿́ʽɟɂͮ͝ձڂ@ͽͮڂ΢ʎɟ˱ڂΰ́ͽ՟̿ɟڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂǵڂ̵̿́ʽɟɂͮ ͮʎǵͮ՟͝ڂˍǵ̿ʄɟڂɟ˱́ͽʄʎհڂ΢ʡͮʎڂɟ˱́ͽʄʎڂɂ́˪̵ˍɟΫڂ̵̿́ɂɟ͝͝ڂɿˍ́΢͝հڂʡͮ՟͝ڂǵڂˍʡɿɟ ɂʎǵ˱ʄɟ̿ڂͮ́ڂȻɟڂǵȻˍɟڂͮ́ڂʎǵΞɟڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂ̵ǵͮͮɟ̿˱͝ڂͮ́ڂʎɟˍ̵ڂʄͽʡɎɟڂΰ́ͽձ


ԆԋձڂƉǵʄǵ͝ ԆԍԎ @ǵɂ˅ڂʡ˱ڂɂʎǵ̵ͮɟ̿ڂԐհڂ΢ɟڂɎʡ͝ɂͽ͝͝ɟɎڂͮʎɟڂɂ́˱ɂɟ̵ͮڂ́ɿڂ̿ɟǵɂͮ́̿͝ڂͮ́ڂ˪ǵ˱ǵʄɟڂͮʎɟ ̵̿́ʄ̿ǵ˪ڂɿˍ́΢ձڂÄڂ˪ɟ˱ͮʡ́˱ɟɎڂͮʎǵͮڂ̿ɟǵɂͮ́̿͝ڂɂǵ˱ڂȻɟڂͽ͝ɟɎڂͮ́ڂɂ̿ɟǵͮɟڂ́͝ՈɂǵˍˍɟɎ ͝ǵʄǵ͝ڂ́̿ڂɂ́˪̵ˍɟΫڂ̵̿́ɂɟ͝͝ڂɿˍ́΢͝ձڂƗʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂ΢ʡˍˍڂȻɟڂɎɟɎʡɂǵͮɟɎڂͮ́ڂ͝ͽɂʎ ɿˍ́΢͝ձ Ėɟͮ՟͝ڂͮ͝ǵ̿ͮڂȻΰڂˍ́́˅ʡ˱ʄڂǵͮڂͮʎɟڂ́̿Ɏɟ̿ڂ̵ǵ̿ͮڂ́ɿڂ́ͽ̿ڂɟΞɟ˱ͮڂɎʡǵʄ̿ǵ˪ձڂǓ́ͽڂɂǵ˱ڂ͝ɟɟ ɟΞɟ̿ΰͮʎʡ˱ʄڂ̿ɟˍǵͮɟɎڂͮ́ڂǵ˱ڂ́̿Ɏɟ̿ڂʡ͝ڂͮ̿ʡʄʄɟ̿ɟɎڂǵͽͮ́˪ǵͮʡɂǵˍˍΰڂΞʡǵڂ̿ɟǵɂͮ́̿͝ձ


ԆԋձڂƉǵʄǵ͝ Ԇԍԏ Ǔɟͮհڂͮʎɟ̿ɟ՟͝ڂͮ͝ʡˍˍڂ́͝˪ɟͮʎʡ˱ʄڂ˪ʡ͝͝ʡ˱ʄڂʡ˱ڂͮʎʡ͝ڂɎʡǵʄ̿ǵ˪մڂ΢ʎǵͮڂ͝ʎ́ͽˍɎڂʎǵ̵̵ɟ˱ ΢ʎɟ˱ڂǵ˱ڂ́̿Ɏɟ̿ڂɂ́˪̵ˍɟͮɟ͝Ԭڂǆɟڂ͝ʎ́ͽˍɎڂǵɂͮͽǵˍˍΰڂɎ́ڂͮ΢́ڂͮʎʡ˱ʄ͝մڂʄɟ˱ɟ̿ǵͮɟڂǵ˱ ʡ˱Ξ́ʡɂɟڂŴSڂǵ˱Ɏڂ͝ɟ˱ɎڂʡͮڂΞʡǵڂ˪ǵʡˍڂͮ́ڂͮʎɟڂɂͽͮ́͝˪ɟ̿ձ Ɖʡ˱ɂɟڂ΢ɟڂɂǵ˱՟ͮڂ͝ɟ˱Ɏڂǵڂ˪ǵʡˍڂȻɟɿ́̿ɟڂͮʎɟڂŴSڂʡ͝ڂʄɟ˱ɟ̿ǵͮɟɎհڂͮʎʡ͝ڂ̵̿́ɂɟ͝͝ ͝ʎ́ͽˍɎڂȻɟڂͮ̿ɟǵͮɟɎڂǵ͝ڂգǵڂ΢ʎ́ˍɟդձڂƗʎǵͮڂ̵́͝ɟ͝ڂǵ˱ڂʡ˱ͮɟ̿ɟͮ͝ʡ˱ʄڂ̻ͽɟͮ͝ʡ́˱ ͮʎ́ͽʄʎմڂ΢ʎǵͮڂʡɿڂŴSڂʄɟ˱ɟ̿ǵͮʡ́˱ڂʡ͝ڂɎ́˱ɟڂǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ˍΰԬڂġǵΰȻɟڂͮʎɟ̿ɟ՟͝ ɟΞɟ˱ڂǵڂɎɟɎʡɂǵͮɟɎڂ͝ɟ̿Ξʡɂɟհڂʡ˱Ɏɟ̵ɟ˱Ɏɟ˱ͮڂ́ɿڂ́ͽ̿ڂ˪ǵʡ˱ڂ̵̿́ʄ̿ǵ˪ձڂǆʎʡˍɟ գʄɟ˱ɟ̿ǵͮʡ˱ʄڂǵڂŴSդڂǵ˱Ɏڂգ͝ɟ˱Ɏʡ˱ʄڂǵڂ˪ǵʡˍդڂʡ͝ڂǵڂ͝ʡ˱ʄˍɟڂ̵̿́ɂɟ͝͝հڂʡͮڂͮͽ̿˱͝ڂ́ͽͮ ͮʎǵͮڂͮʎʡ͝ڂ̵̿́ɂɟ͝͝ڂʡͮ͝ɟˍɿڂʡ͝ڂɎʡΞʡɎɟɎڂʡ˱ͮ́ڂ͝ɟΞɟ̿ǵˍڂ͝˪ǵˍˍɟ̿ڂ̵ʡɟɂɟ͝ձ Ɨʎʡ͝ڂʡ͝ڂͮʎɟڂ˅ʡ˱Ɏڂ́ɿڂ̵̿́Ȼˍɟ˪ڂǵڂ͝ǵʄǵڂǵʡ˪͝ڂͮ́ڂ́͝ˍΞɟձ


ԆԋձڂƉǵʄǵ͝ ԆԍԐ ǆɟ՟ˍˍڂͮ͝ǵ̿ͮڂȻΰڂǵɎɎʡ˱ʄڂǵ˱ڂ հڂͮʎʡ͝ڂʡ͝ڂͮʎɟڂ̿ɟǵɂͮ́̿ڂͮʎǵͮ ΢ʡˍˍڂ́Ξɟ̿͝ɟɟڂͮʎɟڂ̵̿́ɂɟ͝͝ڂǵ͝ڂǵڂ΢ʎ́ˍɟձ


ԆԋձڂƉǵʄǵ͝ ԆԎԅ ǆʎǵͮڂͮʎʡ͝ڂ̿ɟǵɂͮ́̿ڂ͝ʎ́ͽˍɎڂɎ́ڂʡ͝ڂʡ͝͝ͽɟڂͮ΢́ڂɂ́˪˪ǵ˱Ɏ͝մڂɿʡ̿ͮ͝ڂɂ̿ɟǵͮɟڂǵڂŴSհ ˱ɟΫͮڂ͝ɟ˱Ɏڂͮʎɟڂ˪ǵʡˍձڂÄ˱ڂ́ͽ̿ڂɎʡǵʄ̿ǵ˪հڂʡͮڂ΢́ͽˍɎڂˍ́́˅ڂ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟڂͮʎʡ͝մ ġǵΰȻɟڂΰ́ͽڂɂǵ˱ڂǵˍ̿ɟǵɎΰڂ͝ɟɟڂ΢ʎɟ̿ɟڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂ΢ʡͮʎڂͮʎʡ͝մڂ́ͽ̿ڂ̿ɟǵɂͮ́̿ڂ΢ʡˍˍ ˍʡͮ͝ɟ˱հڂ˱́ͮڂ́˱ˍΰڂͮ́ڂͮʎɟڂ ڂɟΞɟ˱ͮհڂȻͽͮڂǵˍ́͝ڂͮ́ڂͮʎɟ ڂǵ˱Ɏڂ ڂɟΞɟ˱ͮ͝մڂɿ̿́˪ڂͮʎɟڂ́ͽͮ͝ʡɎɟհڂͮʎɟ͝ɟ ɟΞɟ˱ͮ͝ڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂ́˱ɟڂ̵̿́ɂɟ͝͝հڂ́͝ڂʡͮ՟͝ڂľČڂͮ́ڂʎǵ˱Ɏˍɟڂͮʎɟ˪ڂʡ˱ڂͮʎɟڂ͝ǵ˪ɟ ̿ɟǵɂͮ́̿ձ


ԆԋձڂƉǵʄǵ͝ ԆԎԆ ľͽ̿ڂ̿ɟǵɂͮ́̿ڂ΢́ͽˍɎڂˍ́́˅ڂ́͝˪ɟͮʎʡ˱ʄڂˍʡ˅ɟڂͮʎʡ͝մ ͝ڂΰ́ͽڂɂǵ˱ڂ͝ɟɟհڂͮʎɟڂȻǵ͝ʡɂڂʡɎɟǵڂ́ɿڂ͝ǵʄǵ͝ڂʡ͝˱՟ͮڂ˱ɟ΢ձڂǆɟ՟̿ɟڂʽͽͮ͝ڂͮ̿͝ͽɂͮͽ̿ʡ˱ʄ ɂ́ɎɟڂǵڂˍʡͮͮˍɟڂɎʡɿɿɟ̿ɟ˱ͮˍΰձڂ@ΰڂɎ́ʡ˱ʄڂ́͝հڂ΢ɟ՟̿ɟڂʄɟͮͮʡ˱ʄڂǵڂɿɟ΢ڂǵɎΞǵ˱ͮǵʄɟ͝ձ ʡ̿ͮ͝հڂ͝ǵʄǵ͝ڂɂǵ˱ڂ˪ǵ˱ǵʄɟڂͮʎɟʡ̿ڂʡ˱ͮɟ̿˱ǵˍڂͮ͝ǵͮɟհڂʽͽͮ͝ڂˍʡ˅ɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ձڂǓ́ͽ ɂ́ͽˍɎڂˍʡͮ͝ɟ˱ڂɿ́̿ڂɟΞɟ˱ͮ͝հڂͮ́̿͝ɟڂ́͝˪ɟڂ́ɿڂͮʎɟʡ̿ڂɎǵͮǵڂǵ͝ڂɂˍǵ͝͝ڂΞǵ̿ʡǵȻˍɟ͝ڂǵ˱Ɏ ˪ǵ˅ɟڂɎɟɂʡ͝ʡ́˱͝ڂȻǵ͝ɟɎڂ́˱ڂͮʎǵͮڂͮ͝ǵͮɟڂˍǵͮɟ̿ڂʡ˱ڂͮʎɟڂ̵̿́ɂɟ͝͝ձ


ԆԋձڂƉǵʄǵ͝ ԆԎԇ Ɖɟɂ́˱Ɏհڂΰ́ͽڂɂ́ͽˍɎڂʡ˱ͮ̿́Ɏͽɂɟڂǵڂ΢ǵΰڂ́ɿڂ͝ɟ̿ʡǵˍʡφʡ˱ʄڂ͝ǵʄǵ͝ڂǵ˱Ɏڂ̵ɟ̿͝ʡͮ͝ʡ˱ʄ ͮʎɟ˪ڂͮ́ڂɎʡ͝˅ձڂÄ˪ǵʄʡ˱ɟڂǵڂ̵̿́ɂɟ͝͝ڂͮʎǵͮڂɂ́ͽˍɎڂͮǵ˅ɟڂɎǵΰ͝ڂͮ́ڂɂ́˪̵ˍɟͮɟڂǵ˱Ɏ ͮʎǵͮڂ́͝˪ɟͮʡ˪ɟ͝ڂ˱ɟɟɎ͝ڂǵڂɎɟɂʡ͝ʡ́˱ڂͮ́ڂȻɟڂ˪ǵɎɟڂͮ́ڂ˪́Ξɟڂǵˍ́˱ʄձڂǓ́ͽڂɂ́ͽˍɎ ǵͮͮǵɂʎڂǵڂͽ˱ʡ̻ͽɟڂʡɎɟ˱ͮʡɿʡɟ̿ڂͮ́ڂǵڂ͝ǵʄǵڂǵ˱Ɏڂ̵ɟ̿͝ʡͮ͝ڂʡͮڂ́͝ڂͮʎǵͮڂΰ́ͽڂɂǵ˱ڂ̿ɟͮ̿ʡɟΞɟ ʡͮڂǵͮڂǵڂˍǵͮɟ̿ڂ̵́ʡ˱ͮڂʡ˱ڂͮʡ˪ɟձ ʡ˱ǵˍˍΰհڂ͝ǵʄǵ͝ڂɂ́ͽˍɎڂʎǵ˱Ɏˍɟڂ̿́ˍˍȻǵɂ˅ڂɿͽ˱ɂͮʡ́˱ǵˍʡͮΰڂʡɿڂ́͝˪ɟͮʎʡ˱ʄڂʄ́ɟ͝ڂ΢̿́˱ʄ ́͝˪ɟ΢ʎɟ̿ɟڂʡ˱ڂͮʎɟڂ̵̿́ɂɟ͝͝ձڂÄɿڂͮʎ́͝ɟڂɟ̿̿́̿͝ڂǵ̿ɟڂ̿ɟ̵̿ɟ͝ɟ˱ͮɟɎڂǵ͝ڂɟΞɟ˱ͮ͝հڂΰ́ͽ ɂ́ͽˍɎڂʎ́́˅ڂʡ˱ͮ́ڂͮʎɟ˪ڂǵ˱Ɏհڂɿ́̿ڂɟΫǵ˪̵ˍɟհڂʡ͝͝ͽɟڂ́͝˪ɟڂɂ́˪˪ǵ˱Ɏ͝ڂͮ́ڂ̿ɟ͝ɟͮ ͮʎɟڂɎǵͮǵȻǵ͝ɟڂͮ͝ǵͮɟڂȻǵɂ˅ڂͮ́ڂ΢ʎɟ̿ɟڂʡͮڂ΢ǵ͝ڂȻɟɿ́̿ɟڂͮʎɟڂ̵̿́ɂɟ͝͝ڂͮ͝ǵ̿ͮɟɎڂ́̿ ˪ǵΰȻɟڂ˱́ͮʡɿΰڂͮʎɟڂ̿ʡʄʎͮڂ̵ɟ̿́͝˱ڂǵȻ́ͽͮڂͮʎɟڂɿǵʡˍͽ̿ɟձ żɟ˪ɟ˪Ȼɟ̿ڂͮʎǵͮڂͮʎɟ̿ɟڂǵ̿ɟڂ΢ǵΰ͝ڂͮ́ڂ́͝ˍΞɟڂ́ͽ̿ڂʡ˱ʡͮʡǵˍڂɟΫǵ˪̵ˍɟڂ΢ʡͮʎ́ͽͮڂͽ͝ʡ˱ʄ ͝ǵʄǵ͝մڂ΢ɟڂɂ́ͽˍɎڂʎǵΞɟڂǵڂ͝ʡ˱ʄˍɟڂ̿ɟǵɂͮ́̿ڂ˪ɟͮʎ́Ɏڂͮʎǵͮڂˍʡͮ͝ɟ˱͝ڂɿ́̿ڂͮʎɟ ڂɟΞɟ˱ͮհڂǵ˱Ɏڂͮʎǵͮڂ΢ʡˍˍڂʄɟ˱ɟ̿ǵͮɟڂǵڂŴSڂǵ˱Ɏڂ͝ɟ˱Ɏڂǵڂ˪ǵʡˍڂʡ˱ ͝ɟ̻ͽɟ˱ɂɟձڂƗʎʡ͝ڂ́͝ˍͽͮʡ́˱ڂʡ͝ڂɎɟɿʡ˱ʡͮɟˍΰڂɟ˱́ͽʄʎڂʡɿڂΰ́ͽ՟̿ɟڂ΢́̿˅ʡ˱ʄڂʡ˱ڂǵ ɂɟ˱ͮ̿ǵˍʡφɟɎڂɂ́ɎɟȻǵ͝ɟձ Ɖǵʄǵ͝ڂɎ́ڂʎǵΞɟڂͮʎɟʡ̿ڂ̵ˍǵɂɟڂʡ˱ڂɂ́˪̵ˍɟΫڂǵ̵̵ˍʡɂǵͮʡ́˱͝հڂɟ̵͝ɟɂʡǵˍˍΰڂʡɿڂΰ́ͽ՟̿ɟ ΢́̿˅ʡ˱ʄڂʡ˱ڂǵڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪ڂ΢ʎɟ̿ɟڂͮʎɟ̿ɟ՟͝ڂ˱́ڂ́ͮʎɟ̿ڂ΢ǵΰڂȻͽͮڂͮʎɟ ʎǵ˱ɎˍɟڂɟΞɟ˱ͮ͝ڂǵ͝ΰ˱ɂʎ̿́˱́ͽ͝ˍΰձڂƗʎɟΰڂǵ̿ɟڂǵڂʄ́́Ɏڂ́͝ˍͽͮʡ́˱ڂɿ́̿ڂǵڂ̵͝ɟɂʡɿʡɂڂ͝ɟͮ ́ɿڂ̵̿́Ȼˍɟ˪͝ձ


ԆԎԉ ǆɟ՟Ξɟڂɂ́Ξɟ̿ɟɎڂͮʎɟڂȻǵ͝ʡɂ͝ڂǵ˱Ɏڂʎ́΢ڂͮ́ڂͽ͝ɟ ͮʎɟ˪ڂʡ˱ڂ̵̿ǵɂͮʡɂɟձڂƣ̵ڂͮʡˍˍڂ˱́΢հڂ΢ɟ՟Ξɟڂ˪ǵʡ˱ˍΰ ɿ́ɂͽ͝ɟɎڂ́˱ڂͮʎɟڂʄ́́Ɏڂ̵ǵ̿ͮ͝ڂ́ɿڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄձڂǆɟڂ˱ɟɟɎڂͮ́ڂȻɟڂ̿ɟǵˍʡͮ͝ʡɂڂͮʎ́ͽʄʎմ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɂ́˪ɟ͝ڂ΢ʡͮʎڂǵڂ͝ɟͮڂ́ɿ ɂʎǵˍˍɟ˱ʄɟ͝ڂͮʎǵͮڂɎ́˱՟ͮڂɟΫʡͮ͝ڂʡ˱ڂ˱́̿˪ǵˍڂHżƣS ǵ̵̵ˍʡɂǵͮʡ́˱͝ձڂǆɟڂʄɟͮڂˍ́ͮ͝ڂ́ɿڂΞǵˍͽɟڂʡ˱ڂ̿ɟͮͽ̿˱հ Ɏ́˱՟ͮڂʄɟͮڂ˪ɟڂ΢̿́˱ʄհڂȻͽͮڂ΢ɟڂ˱ɟɟɎڂͮ́ ̿ǵͮʡ́˱ǵˍˍΰڂǵɎɎ̿ɟ͝͝ڂͮʎ́͝ɟڂɂʎǵˍˍɟ˱ʄɟ͝ڂǵ˱Ɏ ɿʡ˱Ɏڂ΢ǵΰ͝ڂ́ɿڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂͮʎɟ˪ձ Ɨʎʡ͝ڂ̵ǵ̿ͮڂ́ɿڂͮʎɟڂȻ́́˅ڂʡ͝ڂǵڂɂ́ˍˍɟɂͮʡ́˱ڂ́ɿ ͮ͝ǵ˱Ɏǵˍ́˱ɟڂ̵ͮ́ʡɂ͝ڂͮʎǵͮڂΰ́ͽڂɂǵ˱ڂ̿ɟɿɟ̿ڂͮ́ ΢ʎɟ˱ɟΞɟ̿ڂΰ́ͽ՟̿ɟڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂǵڂ̵͝ɟɂʡɿʡɂ ̵̿́Ȼˍɟ˪ձڂƗʎɟڂȻɟǵͽͮΰڂʡ͝ڂͮʎǵͮڂǵˍ˪́ͮ͝ڂǵˍˍ ̵̿́Ȼˍɟ˪͝ڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂǵ̿ɟڂǵˍ̿ɟǵɎΰ ́͝ˍΞɟɎձڂǓ́ͽڂʽͽͮ͝ڂ˱ɟɟɎڂͮ́ڂ˅˱́΢ڂͮʎɟڂ̿ʡʄʎͮ ́͝ˍͽͮʡ́˱͝ڂɿ́̿ڂͮʎɟ˪ձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԎԊ ľ˱ɟڂ́ɿڂͮʎɟڂ́˱ˍΰڂɂɟ̿ͮǵʡ˱ͮʡɟ͝ڂʡ˱ڂ́͝ɿͮ΢ǵ̿ɟڂɎɟΞɟˍ̵́˪ɟ˱ͮڂʡ͝ڂͮʎǵͮڂ˪́ͮ͝ڂͮʎʡ˱ʄ͝ ΢ʡˍˍڂɂʎǵ˱ʄɟհڂǵ˱Ɏڂǵˍ˪́ͮ͝ڂ˱́ͮʎʡ˱ʄڂʡ͝ڂ̵ɟ̿˪ǵ˱ɟ˱ͮձڂƗʎɟڂ͝ǵ˪ɟڂʄ́ɟ͝ڂɿ́̿ڂǵ˱ ɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪ձڂǆɟ՟ΞɟڂɎʡ͝ɂ́Ξɟ̿ɟɎڂͮʎǵͮڂ˪ǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂͮʎɟ ̿ɟǵɎڂ͝ʡɎɟڂ́ɿڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʡ͝ڂͮ̿ʡΞʡǵˍնڂʡͮ՟͝ڂɟΞɟ˱ڂ́˱ɟڂ́ɿڂͮʎɟڂˍǵ̿ʄɟڂȻɟ˱ɟɿʡͮ͝ڂ́ɿ ɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪͝ձڂġǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂͮʎɟڂ΢̿ʡͮɟڂ͝ʡɎɟڂʡ͝ڂǵ˱́ͮʎɟ̿ ͮ́̿͝ΰڂͮʎ́ͽʄʎձ Äڂ΢ǵ˱ͮڂͮ́ڂɂˍǵ̿ʡɿΰڂ́͝˪ɟͮʎʡ˱ʄڂͽ̵ɿ̿́˱ͮմڂͮʎɟڂ̵̿́Ȼˍɟ˪ڂ́ɿڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂɂʎǵ˱ʄɟڂʡ˱ ǵ˱ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪ڂʡ͝ڂǵˍ̿ɟǵɎΰڂ́͝ˍΞɟɎձڂÄ˱ڂɿǵɂͮհڂͮʎɟ̿ɟڂǵ̿ɟڂ˪ǵ˱ΰ ́͝ˍͽͮʡ́˱͝ڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂɂʎǵ˱ʄɟڂǵ˱ɎڂΞɟ̿͝ʡ́˱ʡ˱ʄհڂǵ˱Ɏڂʡͮ՟͝ڂ́˱ˍΰڂǵڂ˪ǵͮͮɟ̿ڂ́ɿ ̵ʡɂ˅ʡ˱ʄڂͮʎɟڂ̿ʡʄʎͮڂ́˱ɟڂɿ́̿ڂͮʎɟڂ̿ʡʄʎͮڂɂʡ̿ɂͽ˪ͮ͝ǵ˱ɂɟ͝ձڂÄͮڂʡ͝ڂͮ̿ͽɟڂͮʎǵͮڂɎɟǵˍʡ˱ʄ ΢ʡͮʎڂɂʎǵ˱ʄɟ͝ڂʡ˱ڂǵ˱ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪ڂʡ͝ڂɎʡɿɿɟ̿ɟ˱ͮڂɂ́˪̵ǵ̿ɟɎڂͮ́ڂǵ HżƣSڂǵ̵̵ˍʡɂǵͮʡ́˱ձڂSʡɿɿɟ̿ɟ˱ͮڂɎ́ɟ͝˱՟ͮڂ˪ɟǵ˱ڂȻɟͮͮɟ̿ڂ́̿ڂ΢́̿͝ɟڂͮʎ́ͽʄʎհڂǵ˱Ɏڂʡͮ՟͝ ʡ˪̵́̿ͮǵ˱ͮڂͮ́ڂ˅ɟɟ̵ڂͮʎǵͮڂʡ˱ڂ˪ʡ˱Ɏձ Ɖ́˪ɟڂͮɟɂʎ˱ʡ̻ͽɟ͝ڂʡ˱ڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂ˪ʡʄʎͮڂ͝ɟɟ˪ڂɂ́ͽ˱ͮɟ̿ʡ˱ͮͽʡͮʡΞɟڂʡɿڂΰ́ͽ՟̿ɟ ɂ́˪ʡ˱ʄڂǵͮڂͮʎɟڂ̵̿́Ȼˍɟ˪ڂɿ̿́˪ڂǵڂHżƣSڂ̵ɟ̵̿͝ɟɂͮʡΞɟհڂȻͽͮڂ̿ɟ˪ɟ˪Ȼɟ̿ڂ΢ʎǵͮڂ΢ɟ ʄǵʡ˱ڂɿ̿́˪ڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձڂSɟ̵ɟ˱Ɏʡ˱ʄڂ́˱ڂͮʎɟڂ˅ʡ˱Ɏڂ́ɿڂ̵̿́ʽɟɂͮհڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂɎɟˍʡΞɟ̿͝ڂ˪ͽɂʎڂ˪́̿ɟڂͮʎǵ˱ڂʡͮڂɂ́ͮ͝͝ձ ʡ̿ͮ͝հڂ΢ɟ՟ˍˍڂ͝ɟͮڂͮʎɟڂ͝ɂɟ˱ɟڂͮ́ڂɎʡ͝ɂ́Ξɟ̿ڂ΢ʎǵͮڂ˅ʡ˱Ɏڂ́ɿڂ̵̿́Ȼˍɟ˪͝ڂ΢ɟڂ˪ʡʄʎͮڂ̿ͽ˱ ʡ˱ͮ́ձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԎԋ Ä˪ǵʄʡ˱ɟڂΰ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂʎǵ͝ڂȻɟɟ˱ڂʡ˱ڂ̵̿́Ɏͽɂͮʡ́˱ڂɿ́̿ڂͮ΢́ڂΰɟǵ̿͝հڂǵ˱Ɏ ͝ͽɎɎɟ˱ˍΰڂǵڂ˪ǵʽ́̿ڂɂʎǵ˱ʄɟڂͮ́ڂͮʎɟڂ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮڂʡ͝ڂ̿ɟ̻ͽʡ̿ɟɎձڂĩ́΢հڂɂ́˱͝ʡɎɟ̿ ɿ́̿ڂɟΫǵ˪̵ˍɟհڂͮʎǵͮڂͮʎɟڂ˱ɟ΢ڂSŴżڂʄͽʡɎɟˍʡ˱ɟ͝ڂʽͽͮ͝ڂɂǵ˪ɟڂʡ˱ͮ́ڂɟɿɿɟɂͮհڂǵ˱Ɏڂǵˍˍ ɂͽͮ́͝˪ɟ̿͝ڂͮʎǵͮڂɎ́˱՟ͮڂʎǵΞɟڂǵ˱ڂǵɂɂ́ͽ˱ͮڂՌڂʡ˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝մڂʄͽɟͮ͝͝ڂ΢ʎ́ ɂʎɟɂ˅ɟɎڂ́ͽͮڂǵڂɂǵ̿ͮڂՌڂ˪ͽͮ͝ڂʄʡΞɟڂɟΫ̵ˍʡɂʡͮڂ̵ɟ̿˪ʡ͝͝ʡ́˱ڂͮʎǵͮڂͮʎɟʡ̿ڂɎǵͮǵڂ˪ǵΰڂȻɟ ͽ͝ɟɎڂǵɂɂ́̿Ɏʡ˱ʄڂͮ́ڂͮʎɟڂ̵̿ʡΞǵɂΰڂʄͽʡɎɟˍʡ˱ɟ͝ڂˍʡͮ͝ɟɎڂ́˱ڂͮʎɟڂ΢ɟȻ͝ʡͮɟձ Ä˱ڂ́ͮʎɟ̿ڂ΢́̿Ɏ͝հڂ΢ɟڂ˱ɟɟɎڂͮ́ڂǵɎɎڂǵ˱ڂ ڂ̵̵̿́ɟ̿ͮΰ ́˱ڂ́ͽ̿ڂ ڂɟΞɟ˱ͮմ Ɖ́ڂ΢ɟڂ˪ǵ˅ɟڂͮʎɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ́ͽ̿ڂɟΞɟ˱ͮհڂͽ̵Ɏǵͮɟڂͮʎɟڂ̵̿́ʽɟɂͮ́̿͝ڂǵ˱Ɏڂ̿ɟǵɂͮ́̿͝ ͮ́ڂͽ˱Ɏɟ̿ͮ͝ǵ˱Ɏڂͮʎ́͝ɟڂɂʎǵ˱ʄɟ͝ڂǵɂɂ́̿Ɏʡ˱ʄˍΰհڂȻͽͮڂɿʡ˱Ɏڂ́ͽ̿ڂɂ́Ɏɟڂ΢ʡˍˍڂȻ̿ɟǵ˅ձ Ɨʎɟڂʡ͝͝ͽɟڂˍʡɟ͝ڂ΢ʡͮʎڂǵˍˍڂ̵̿ɟΞʡ́ͽ͝ˍΰڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝մڂ́ˍɎɟ̿ڂ͝ɟ̿ʡǵˍʡφɟɎڂΞɟ̿͝ʡ́˱͝ ́ɿڂͮʎɟڂ ڂɂˍǵ͝͝ڂ˪ʡ͝͝ڂͮʎʡ͝ڂ ̵̵̿́ɟ̿ͮΰձڂƗ̿ΰʡ˱ʄڂͮ́ڂͽ˱͝ɟ̿ʡǵˍʡφɟڂ́ˍɎɟ̿ڂɟΞɟ˱ͮ͝ڂԲ΢ʎʡɂʎڂʎǵ̵̵ɟ˱͝ڂ΢ʎɟ˱ ̿ɟɂ́˱ͮ͝ʡͮͽͮʡ˱ʄڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂɿ́̿ڂɟΫǵ˪̵ˍɟԳڂ΢ʡˍˍڂɿǵʡˍڂȻɟɂǵͽ͝ɟڂ́͝˪ɟڂɎǵͮǵ ʡ͝ڂ˪ʡ͝͝ʡ˱ʄձ ̵̵̿́ǵɂʎʡ˱ʄڂͮʎʡ͝ڂ̵̿́Ȼˍɟ˪ڂ΢ʡͮʎڂǵڂHżƣSڂ˪ʡ˱Ɏ͝ɟͮհڂ΢ɟڂ˅˱́΢ڂͮʎǵͮڂ΢ɟڂɂǵ˱ ͽ͝ɟڂ˪ʡʄ̿ǵͮʡ́˱͝ڂǵ͝ڂǵڂ́͝ˍͽͮʡ́˱ձڂǆɟڂɂ́ͽˍɎڂɂʎǵ˱ʄɟڂͮʎɟڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂʡ˱ڂͮʎɟ ɎǵͮǵȻǵ͝ɟڂͽ͝ʡ˱ʄڂǵڂ͝ɂ̿ʡ̵ͮڂ΢ʎɟ˱ڂɎɟ̵ˍ́ΰʡ˱ʄڂ́ͽ̿ڂɂ́Ɏɟڂͮ́ڂ̵̿́Ɏͽɂͮʡ́˱հڂǵ˱Ɏڂ΢ɟ՟̿ɟ ́˱ڂ́ͽ̿ڂ΢ǵΰڂǵʄǵʡ˱ձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԎԍ @ͽͮڂ̿ɟ˪ɟ˪Ȼɟ̿ڂʎ́΢ڂ΢ɟ՟Ξɟڂǵˍ΢ǵΰ͝ڂ͝ǵʡɎڂͮʎǵͮڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿ ͮ̿ͽͮʎձڂÄɿڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂɂʎǵ˱ʄɟڂͮʎǵͮڂͮ̿ͽͮʎڂɿ́̿ڂ̵ǵͮ͝ڂɟΞɟ˱ͮ͝հڂͮʎɟ̿ɟڂ΢ʡˍˍڂȻɟڂǵ ˱ͽ˪Ȼɟ̿ڂ́ɿڂ̵̿́Ȼˍɟ˪͝ձ ʡ̿ͮ͝հڂ΢ɟڂɂǵ˱՟ͮڂͮ̿ͽͮ͝ڂ́ͽ̿ڂɟΞɟ˱ͮڂˍ́ʄڂͮ́ڂȻɟڂʡ˪˪ͽͮǵȻˍɟڂǵ˱ΰ˪́̿ɟձڂÄ˪˪ͽͮǵȻʡˍʡͮΰ ʡ͝ڂǵڂȻɟǵͽͮʡɿͽˍڂͮʎʡ˱ʄڂʡ˱ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձڂƗʎɟڂɿǵɂͮڂͮʎǵͮڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂʡ˪˪ͽͮǵȻˍɟ ǵ˱Ɏڂ˱ɟΞɟ̿ڂɂʎǵ˱ʄɟɎڂʡ͝ڂͮʎɟڂɂ́̿˱ɟ̿ͮ́͝˱ɟڂ̵̿ʡ˱ɂʡ̵ˍɟڂͮʎǵͮڂǵˍˍ́΢͝ڂͽ͝ڂͮ́ڂ˪ǵ˅ɟڂǵ ˱ͽ˪Ȼɟ̿ڂ́ɿڂǵ͝͝ͽ˪̵ͮʡ́˱͝ڂͮʎ̿́ͽʄʎ́ͽͮڂ́ͽ̿ڂɂ́ɎɟȻǵ͝ɟձڂƗʎɟڂɿǵɂͮڂͮʎǵͮڂ΢ɟڂɂǵ˱ ͮʎ̿́΢ڂǵ΢ǵΰڂǵˍˍڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂͮ͝ǵͮɟڂǵ˱Ɏڂͮ̿ͽͮ͝ڂʡͮڂͮ́ڂȻɟڂ̿ɟȻͽʡˍͮڂɿ̿́˪ڂɟΞɟ˱ͮ͝ ͮ́ڂͮʎɟڂ͝ǵ˪ɟڂ̿ɟ͝ͽˍͮհڂʡ͝ڂ́˱ɟڂ͝ͽɂʎڂʄͽǵ̿ǵ˱ͮɟɟձڂ˱́ͮʎɟ̿ڂ́˱ɟڂʡ͝ڂͮʎǵͮڂ΢ɟڂɂǵ˱ ʡ˱ɂ̿ɟ˪ɟ˱ͮǵˍˍΰڂǵɎɎڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ˱Ɏڂ˅˱́΢ڂͮʎǵͮڂͮʎɟΰڂ΢ʡˍˍڂȻɟڂȻǵ͝ɟɎڂ́˱ڂɟΫǵɂͮˍΰ ͮʎɟڂ͝ǵ˪ɟڂɎǵͮǵڂǵ͝ڂ̵̿ɟΞʡ́ͽ͝ڂ̵̿́ʽɟɂͮʡ́˱͝ձ Ɨʎɟڂ͝ɟɂ́˱Ɏڂ̵̿́Ȼˍɟ˪ڂ΢ʡͮʎڂɂʎǵ˱ʄʡ˱ʄڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂʡ͝˱՟ͮڂ́ȻΞʡ́ͽ͝ڂʡ˱ڂ͝˪ǵˍˍɟ̿ ̵̿́ʽɟɂͮ͝ڂȻͽͮڂʡ͝ڂǵڂ̵ǵʡ˱ɿͽˍڂ̿ɟǵˍʡͮΰڂʡ˱ڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪͝ڂԲ΢ɟ՟ˍˍڂɂ́Ξɟ̿ڂͮʎʡ͝ ̵ͮ́ʡɂڂʡ˱ڂɎɟ̵ͮʎڂ́́͝˱ԳձڂƗʎɟ̿ɟڂɂ́ͽˍɎڂȻɟڂ˱ͽ˪ɟ̿́ͽ͝ڂɂ́˱͝ͽ˪ɟ̿͝ڂˍʡͮ͝ɟ˱ʡ˱ʄڂɿ́̿ ͮʎɟڂ͝ǵ˪ɟڂɟΞɟ˱ͮڂ́˱ڂɎʡɿɿɟ̿ɟ˱ͮڂ͝ɟ̿Ξɟ̿͝հڂǵ˱Ɏڂ΢ɟڂɎ́˱՟ͮڂʎǵΞɟڂɎʡ̿ɟɂͮڂɂ́˱ͮ̿́ˍڂ́Ξɟ̿ ǵˍˍڂ́ɿڂͮʎɟ˪ձڂǆɟڂɂǵ˱՟ͮڂʽͽͮ͝ڂɂʎǵ˱ʄɟڂ̵̿ɟΞʡ́ͽ͝ˍΰڂ̿ɟɂ́̿ɎɟɎڂɟΞɟ˱ͮ͝ڂǵ˱ɎڂɟΫ̵ɟɂͮ ǵˍˍڂ́ɿڂͮʎ́͝ɟڂɂ́˱͝ͽ˪ɟ̿͝ڂͮ́ڂ˅˱́΢ڂǵȻ́ͽͮڂͮʎǵͮڂɂʎǵ˱ʄɟհڂˍɟͮڂǵˍ́˱ɟڂɟΫ̵ɟɂͮڂͮʎɟ˪ ͮ́ڂʎǵ˱Ɏˍɟڂͮʎǵͮڂɂʎǵ˱ʄɟڂɂ́̿̿ɟɂͮˍΰձ ʡ˱ǵˍˍΰհڂǵɎɎʡ˱ʄڂǵڂ͝ʡ˱ʄˍɟڂ̵̵̿́ɟ̿ͮΰڂʡ͝ڂǵڂ̿ɟˍǵͮʡΞɟˍΰڂ͝˪ǵˍˍڂɂʎǵ˱ʄɟհڂȻͽͮڂɂǵ˱ڂΰ́ͽ ʡ˪ǵʄʡ˱ɟڂ΢ʎǵͮڂ˅ʡ˱Ɏڂ́ɿڂ΢́̿˅ڂ΢́ͽˍɎڂ˱ɟɟɎڂͮ́ڂȻɟڂɎ́˱ɟڂʡɿڂʡͮڂ΢ǵ͝ڂ˪́̿ɟڂɂ́˪̵ˍɟΫ ͮʎǵ˱ڂͮʎǵͮԬڂǆʎǵͮڂ΢́ͽˍɎڂʎǵ̵̵ɟ˱ڂ΢ʡͮʎڂ̵̵̿́ɟ̿ͮʡɟ͝ڂȻɟʡ˱ʄڂ̿ɟ˱ǵ˪ɟɎڂ́̿ڂ̵̵̿́ɟ̿ͮΰ Ɏǵͮǵڂͮ́̿͝ɟɎڂʡ˱ڂǵ˱́ͮʎɟ̿ڂɿ́̿˪ǵͮԬ ƗʎɟڂȻ́ͮͮ́˪ڂˍʡ˱ɟڂʡ͝մڂͮʎɟڂ ڂ̵̵̿́ɟ̿ͮΰڂɎʡɎ˱՟ͮڂɟΫʡͮ͝ Ȼɟɿ́̿ɟڂɎɟ̵ˍ́ΰʡ˱ʄڂͮʎʡ͝ڂ˱ɟ΢ڂɿɟǵͮͽ̿ɟհڂǵ˱Ɏڂ΢ɟڂ͝ʎ́ͽˍɎ˱՟ͮڂɿʡʄʎͮڂͮʎǵͮڂʡɎɟǵձڂƗʎɟ ́ˍɎڂɟΞɟ˱ͮ͝ڂ΢ʡˍˍڂͮ͝ǵΰڂɟΫǵɂͮˍΰڂǵ͝ڂͮʎɟΰڂ΢ɟ̿ɟڂ΢ʎɟ˱ڂ́̿ʡʄʡ˱ǵˍˍΰڂɎʡ̵͝ǵͮɂʎɟɎձ ľͽ̿ڂ́̿ʡʄʡ˱ǵˍڂɟΞɟ˱ͮ͝ڂͮ͝ʡˍˍڂɂǵ˱՟ͮڂȻɟڂ̿ɟɂ́˱ͮ͝ʡͮͽͮɟɎհڂ́͝ڂʎ́΢ڂɎ́ڂ΢ɟڂ́͝ˍΞɟڂͮʎɟ ̵̿́Ȼˍɟ˪ڂͮʎɟ˱Ԭ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԎԎ ǆɟ՟ˍˍڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂͮʎɟڂ͝ʡ˪̵ˍɟͮ͝ڂǵ̵̵̿́ǵɂʎڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿ ɂʎǵ˱ʄɟ͝մڂΞɟ̿͝ʡ́˱ʡ˱ʄڂɟΞɟ˱ͮ͝ձڂÄɿڂ΢ɟڂǵ͝͝ʡʄ˱ڂǵڂΞɟ̿͝ʡ́˱ڂͮ́ڂ́ͽ̿ڂɟΞɟ˱ͮڂɂˍǵ͝͝ɟ͝հ ǵ˱ɎڂȻͽ˪̵ڂͮʎǵͮڂΞɟ̿͝ʡ́˱ڂ́˱ɂɟڂ΢ɟڂ˪ǵɎɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂǵ˱ڂɟΞɟ˱ͮհڂ΢ɟڂɂǵ˱ڂͽ͝ɟ ͮʎǵͮڂΞɟ̿͝ʡ́˱ڂ˱ͽ˪Ȼɟ̿ڂͮ́ڂͮ̿ǵ˱͝ɿ́̿˪ڂ́ˍɎڂɟΞɟ˱ͮ͝ڂͮ́ڂ˱ɟ΢ڂ́˱ɟ͝ڂ́˱ڂͮʎɟڂɿˍΰձڂƗʎʡ͝ ̵̿ǵɂͮʡɂɟڂ́ɿڂͮ̿ǵ˱͝ɿ́̿˪ʡ˱ʄڂʡ͝ڂǵˍ́͝ڂɂǵˍˍɟɎڂͽ̵ɂǵͮ͝ʡ˱ʄմڂ΢ɟ՟̿ɟڂɂ̿ɟǵͮʡ˱ʄڂ˱ɟ΢ɟ̿ Ξɟ̿͝ʡ́˱͝ڂ́ɿڂ́ͽ̿ڂ́ˍɎڂɟΞɟ˱ͮ͝ڂʡ˱ڂ˪ɟ˪́̿ΰձ Ä˱ڂ̵̿ǵɂͮʡɂɟڂͮʎʡ͝ڂ˪ɟǵ˱͝ڂͮʎǵͮڂ́ͽ̿ڂ ڂɟΞɟ˱ͮڂ΢́ͽˍɎڂˍ́́˅ڂˍʡ˅ɟڂͮʎʡ͝ ǵɿͮɟ̿ڂǵɎɎʡ˱ʄڂ մ @ΰڂɎɟɿǵͽˍͮհڂǵˍˍڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮ́̿͝ɟɎڂ΢ʡͮʎڂΞɟ̿͝ʡ́˱ڂ˱ͽ˪Ȼɟ̿ڂ նڂΰ́ͽڂɂǵ˱ڂ́Ξɟ̿̿ʡɎɟ ͮʎǵͮڂΞǵˍͽɟڂȻΰڂͽ͝ʡ˱ʄڂͮʎɟڂ ڂǵͮͮ̿ʡȻͽͮɟձڂÄɿڂ΢ɟڂɂʎǵ˱ʄɟڂͮʎɟڂΞɟ̿͝ʡ́˱ ͮ́ڂ հڂǵˍˍڂ ڂɟΞɟ˱ͮ͝ڂɎʡ̵͝ǵͮɂʎɟɎڂǵɿͮɟ̿ڂͮʎʡ͝ڂɂʎǵ˱ʄɟɎڂ΢ʡˍˍڂȻɟ ˪ǵ̿˅ɟɎڂǵ͝ڂΞɟ̿͝ʡ́˱ڂ ձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԎԏ ġǵ̿˅ʡ˱ʄڂǵ˱ڂɟΞɟ˱ͮڂ΢ʡͮʎڂǵ˱́ͮʎɟ̿ڂΞɟ̿͝ʡ́˱ڂʡ͝˱՟ͮڂɟ˱́ͽʄʎڂͮʎ́ͽʄʎձڂƗʎɟڂ͝ɟɂ́˱Ɏ ̵ʡɟɂɟڂ́ɿڂͮʎɟڂ̵ͽφφˍɟڂʡ͝ڂͮ́ڂ̵̿́ΞʡɎɟڂǵڂɂͽͮ́͝˪ڂ͝ɟ̿ʡǵˍʡφɟ̿ڂɿ́̿ڂͮʎʡ͝ڂɟΞɟ˱ͮհڂ́˱ɟ ͮʎǵͮڂ˅˱́΢͝ڂʎ́΢ڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂɎʡɿɿɟ̿ɟ˱ͮڂΞɟ̿͝ʡ́˱͝ձڂǆɟڂɂǵ˱ڂͽ͝ɟڂͮʎɟ ڂǵͮͮ̿ʡȻͽͮɟڂͮ́ڂɂ́˱ɿʡʄͽ̿ɟڂʡͮձ Ɖͽɂʎڂǵڂ͝ɟ̿ʡǵˍʡφɟ̿ڂ΢́ͽˍɎڂˍ́́˅ڂˍʡ˅ɟڂͮʎʡ͝մ ǆʎɟ˱ڂɎɟ͝ɟ̿ʡǵˍʡφʡ˱ʄڂǵ˱ڂɟΞɟ˱ͮڂՈڂ˪ɟǵ˱ʡ˱ʄڂɂ́˱Ξɟ̿ͮʡ˱ʄڂʡͮڂɿ̿́˪ڂćƉľĩڂͮ́ڂǵ˱ ǵɂͮͽǵˍڂɂˍǵ͝͝ڂՈڂ΢ɟڂɂʎɟɂ˅ڂͮʎɟڂΞɟ̿͝ʡ́˱ڂͮʎǵͮڂ΢ǵ͝ڂͮ́̿͝ɟɎڂ΢ʡͮʎڂʡͮձڂÄɿڂʡ˱ڂ́ͽ̿ڂɂǵ͝ɟհ ʡͮ՟͝ڂΞɟ̿͝ʡ́˱ڂԆհڂ΢ɟڂ˅˱́΢ڂʡͮ՟͝ڂǵ˱ڂ́ˍɎڂ̵ǵΰˍ́ǵɎڂǵ˱Ɏڂ͝ʎ́ͽˍɎڂ˪ǵ˱ͽǵˍˍΰڂ̵̿́ΞʡɎɟڂǵ ɂ́˱Ξɟ̿͝ʡ́˱ձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԎԐ ƣ̵ɂǵͮ͝ʡ˱ʄڂɂǵ˱ڂɿɟɟˍڂˍʡ˅ɟڂ΢ɟ՟̿ɟڂ͝ͽ̵̵́̿ͮʡ˱ʄڂˍɟʄǵɂΰڂɂ́Ɏɟڂʡ˱Ɏɟɿʡ˱ʡͮɟˍΰڂǵ˱Ɏڂͮʎǵͮ ΢ɟڂʎǵΞɟڂͮ́ڂ΢̿ʡͮɟڂɂ́Ɏɟڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂͮʎǵͮڂɟΫ̵ˍʡɂʡͮˍΰձڂżɟ˪ɟ˪Ȼɟ̿ڂͮʎ́ͽʄʎհڂͮʎɟ Ȼɟ˱ɟɿʡͮ͝ڂ΢ɟڂʄɟͮڂɿ̿́˪ڂɟ˱͝ͽ̿ʡ˱ʄڂ́ͽ̿ڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎմ ͮʎɟΰڂ́ͽͮ΢ɟʡʄʎڂͮʎɟڂ˪ǵʡ˱ͮɟ˱ǵ˱ɂɟڂɂ́ͮ͝ڂǵ́͝͝ɂʡǵͮɟɎڂ΢ʡͮʎڂΞɟ̿͝ʡ́˱ʡ˱ʄձ ڂΞǵ̿ʡǵͮʡ́˱ڂ́˱ڂͽ̵ɂǵͮ͝ʡ˱ʄڂʡ͝ڂ΢ʎǵͮڂ̿ɟʄڂǓ́ͽ˱ʄڂɂǵˍˍ͝ڂɟΞɟ˱ͮڂ˱ɟʄ́ͮʡǵͮʡ́˱ձڂƗʎɟ ʡɎɟǵڂʡ͝ڂͮʎǵͮڂͮ́̿͝ɟɎڂɟΞɟ˱ͮ͝ڂɂǵ˱ڂȻɟڂ̿ɟ̵̿ɟ͝ɟ˱ͮɟɎڂǵ͝ڂ͝ɟΞɟ̿ǵˍڂΞɟ̿͝ʡ́˱͝հ Ɏɟ̵ɟ˱Ɏʡ˱ʄڂ́˱ڂ΢ʎ́՟͝ڂɂ́˱͝ͽ˪ʡ˱ʄڂͮʎɟ˪ձڂƗʎʡ͝ڂ̵ǵͮͮɟ̿˱ڂȻɟɂ́˪ɟ͝ڂɟ̵͝ɟɂʡǵˍˍΰ ͽ͝ɟɿͽˍڂ΢ʎɟ˱ڂΰ́ͽ՟̿ɟڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪͝ڂǵ˱Ɏڂ΢ʎɟ˱ڂͮʎɟ̿ɟڂǵ̿ɟ ͝ɟΞɟ̿ǵˍڂɟΞɟ˱ͮڂɂ́˱͝ͽ˪ɟ̿͝ڂͮʎǵͮڂΰ́ͽڂɎ́˱՟ͮڂɎʡ̿ɟɂͮˍΰڂɂ́˱ͮ̿́ˍձ Ä˱ڂ̵̿ǵɂͮʡɂɟڂʡͮڂ˪ɟǵ˱͝ڂͮʎǵͮڂͮʎɟڂ ڂ΢́ͽˍɎڂȻɟڂǵȻˍɟڂͮ́ڂȻɟ ̿ɟͮ̿ʡɟΞɟɎڂǵ͝ڂΞɟ̿͝ʡ́˱ڂԆڂǵ˱ɎڂΞɟ̿͝ʡ́˱ڂԇձڂÄ˪ǵʄʡ˱ɟڂͮʎɟ̿ɟ՟͝ڂǵ˱́ͮʎɟ̿ڂ͝ɟ̿Ξʡɂɟ ˍʡͮ͝ɟ˱ʡ˱ʄڂͮ́ڂͮʎɟڂɟΞɟ˱ͮ͝ڂΰ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂʡ͝ڂɟ˪ʡͮͮʡ˱ʄڂԲͮʎɟڂɎɟͮǵʡˍ͝ڂ́ɿڂʎ́΢ڂͮʎ́͝ɟ ɟΞɟ˱ͮ͝ڂǵ̿ɟڂɟ˪ʡͮͮɟɎڂɎ́˱՟ͮڂ˪ǵͮͮɟ̿ڂɿ́̿ڂ˱́΢հڂΰ́ͽڂɂǵ˱ڂǵ͝͝ͽ˪ɟڂͮʎɟ̿ɟ՟͝ڂ́͝˪ɟ ˅ʡ˱Ɏڂ́ɿڂ ƗƗŴڂˍǵΰɟ̿ڂȻɟͮ΢ɟɟ˱ڂͮʎ́͝ɟڂͮ΢́ڂ͝ɟ̿Ξʡɂɟ͝ձԳڂĩ́΢ڂʡ˪ǵʄʡ˱ɟڂ΢ɟհڂͮʎɟ ̵̿́Ɏͽɂɟ̿͝ڂ́ɿڂɟΞɟ˱ͮ͝հڂ΢ǵ˱ͮڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂͮ́ڂ˪́Ξɟڂɿ́̿΢ǵ̿ɎհڂȻͽͮڂɎ́˱՟ͮڂ΢ǵ˱ͮڂͮ́ ΢ǵʡͮڂͽ˱ͮʡˍڂǵˍˍڂɂ́˱͝ͽ˪ɟ̿͝ڂʎǵΞɟڂɂǵͽʄʎͮڂͽ̵ձ ǆɟڂɂ́ͽˍɎڂ̵̿́ΞʡɎɟڂǵڂ˪ɟɂʎǵ˱ʡ͝˪ڂɿ́̿ڂɂ́˱͝ͽ˪ɟ̿͝ڂͮ́ڂ̵͝ɟɂʡɿΰڂ΢ʎʡɂʎڂΞɟ̿͝ʡ́˱ڂ́ɿ ɟΞɟ˱ͮ͝ڂͮʎɟΰڂǵ̿ɟڂɂ́˪̵ǵͮʡȻˍɟڂ΢ʡͮʎհڂǵ˱Ɏڂ̵̿́ΞʡɎɟڂͮʎɟ˪ڂͮʎɟڂ̵ǵΰˍ́ǵɎڂʡ˱ڂͮʎɟ ɂ́̿̿ɟɂͮڂɿ́̿˪ǵͮձڂƗʎʡ͝ڂǵ̵̵̿́ǵɂʎڂ˪ɟǵ˱͝ڂͮʎǵͮڂΰ́ͽ՟Ɏڂ˱ɟɟɎڂͮ́ڂȻɟڂǵȻˍɟڂͮ́ ɂ́˱Ξɟ̿ͮڂɟΞɟ˱ͮ͝ڂȻɟͮ΢ɟɟ˱ڂǵˍˍڂ̵́͝͝ʡȻˍɟڂΞɟ̿͝ʡ́˱͝ڂΰ́ͽ՟̿ɟڂʄ́ʡ˱ʄڂͮ́ڂ͝ͽ̵̵́̿ͮձڂÄͮ՟͝ Ɏɟɿʡ˱ʡͮɟˍΰڂ˱́ͮڂǵ˱ڂɟǵ͝ΰڂͮǵ͝˅ձ Ǔ́ͽڂɂǵ˱ڂɿɟɟˍڂ΢ɟ՟̿ɟڂΞɟ˱ͮͽ̿ʡ˱ʄڂʡ˱ͮ́ڂͮʎɟڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂ΢́̿ˍɎձڂǓ́ͽڂǵˍ̿ɟǵɎΰ ˅˱́΢ڂͮʎǵͮڂ΢ɟڂ΢́˱՟ͮڂɂ́Ξɟ̿ڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂʡ˱ڂɎɟͮǵʡˍհڂȻͽͮڂ΢ɟ՟ˍˍڂ̵͝ɟ˱Ɏڂǵ ɎɟɎʡɂǵͮɟɎڂɂʎǵ̵ͮɟ̿ڂ́˱ڂͮʎɟڂʄɟ˱ɟ̿ǵˍڂʡɎɟǵ͝ձڂǆɟ՟ˍˍڂˍɟǵΞɟڂɟΞɟ˱ͮڂ˱ɟʄ́ͮʡǵͮʡ́˱ڂʎɟ̿ɟ ɿ́̿ڂ΢ʎǵͮڂʡͮڂʡ͝հڂȻͽͮڂʡɿڂΰ́ͽڂ΢ǵ˱ͮڂͮ́ڂˍɟǵ̿˱ڂ˪́̿ɟڂǵȻ́ͽͮڂʡͮհڂÄ՟Ɏڂ̿ɟɂ́˪˪ɟ˱Ɏ ̿ɟǵɎʡ˱ʄڂ̿ɟʄڂǓ́ͽ˱ʄ՟͝ڂȻ́́˅ڂɂǵˍˍɟɎڂգǃɟ̿͝ʡ́˱ʡ˱ʄڂʡ˱ڂǵ˱ڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂɟɎ Ɖΰͮ͝ɟ˪դձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ Ԇԏԅ Ɨʎɟ̿ɟڂǵ̿ɟڂ́͝˪ɟڂɂǵ͝ɟ͝ڂ΢ʎɟ̿ɟڂΰ́ͽڂ̿ɟǵˍˍΰڂ˱ɟɟɎڂǵڂ΢ǵΰڂ́ɿڂɂ́˱Ξɟ̿ͮʡ˱ʄڂ́ˍɎ ɟΞɟ˱ͮ͝ڂͮ́ڂ˱ɟ΢ڂ́˱ɟ͝ձڂÄɿڂΰ́ͽڂɂǵ˱ڂʄͽǵ̿ǵ˱ͮɟɟڂͮʎǵͮڂǵˍˍڂɂ́˱͝ͽ˪ɟ̿͝ڂ́ɿڂͮʎ́͝ɟ ɟΞɟ˱ͮ͝ڂǵ̿ɟڂ̵̵̿́ɟ̿ˍΰڂͽ̵ɎǵͮɟɎڂǵ͝ڂ΢ɟˍˍڂԲ̵̿́ʽɟɂͮ́̿͝հڂ̿ɟǵɂͮ́̿͝հڂɟΞɟ˱ͮڂ̻ͽɟ̿ʡɟ͝հ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝հڂɟͮɂձԳհڂΰ́ͽڂɂǵ˱ڂɂ́˱͝ʡɎɟ̿ڂͮʎʡ͝ڂǵ̵̵̿́ǵɂʎձ ƗʎɟڂǵɎΞǵ˱ͮǵʄɟڂ́ɿڂ˪ʡʄ̿ǵͮɟɎڂɟΞɟ˱ͮ͝ڂʡ͝ڂͮʎǵͮڂΰ́ͽڂɎ́˱՟ͮڂʎǵΞɟڂͮ́ڂɎɟǵˍڂ΢ʡͮʎ ˍɟʄǵɂΰڂɂ́Ɏɟڂˍʡ˅ɟڂ΢ʡͮʎڂͽ̵ɂǵͮ͝ʡ˱ʄհڂȻͽͮڂͮʎɟڂɎ́΢˱͝ʡɎɟڂʡ͝ڂͮʎǵͮڂΰ́ͽ՟ˍˍڂ˱ɟɟɎڂǵ ΢ǵΰڂ́ɿڂ˪ʡʄ̿ǵͮʡ˱ʄڂΰ́ͽ̿ڂɟΞɟ˱ͮ͝ձڂƉͽɂʎڂ˪ʡʄ̿ǵͮʡ́˱͝ڂ͝ʎ́ͽˍɎ˱՟ͮڂȻɟڂɎ́˱ɟڂ΢ʡͮʎ ƉŻĖڂ̻ͽɟ̿ʡɟ͝ձڂɿͮɟ̿ڂǵˍˍհڂΰ́ͽڂ˱́ͮڂ́˱ˍΰڂ˱ɟɟɎڂͮ́ڂͽ̵Ɏǵͮɟڂΰ́ͽ̿ڂɟΞɟ˱ͮ͝հڂȻͽͮڂǵˍ́͝ ̿ɟ̵ˍǵΰڂǵˍˍڂ̿ɟˍǵͮɟɎڂ̵̿́ʽɟɂͮ́̿͝հڂ΢ʎʡɂʎڂɂǵ˱ڂͮǵ˅ɟڂǵڂˍ́ͮڂ́ɿڂͮʡ˪ɟڂՌڂʎ́ͽ̿͝հڂ˪ǵΰȻɟ ɟΞɟ˱ڂɎǵΰ͝ձ ǆɟ՟ˍˍڂ˱ɟɟɎڂǵڂ΢ǵΰڂͮ́ڂǵͽͮ́˪ǵͮɟڂ́ͽ̿ڂ˪ʡʄ̿ǵͮʡ́˱ڂ̵̿́ɂɟ͝͝ڂǵ˱Ɏڂ˅ɟɟ̵ڂ́ͽ̿ڂ́̿ʡʄʡ˱ǵˍ ǵ̵̵ˍʡɂǵͮʡ́˱ڂ̿ͽ˱˱ʡ˱ʄڂ΢ʎʡˍɟڂʡͮ՟͝ڂ̿ɟȻͽʡˍɎʡ˱ʄڂʡͮ͝ڂͮ͝ǵͮɟڂ΢ʡͮʎڂͮʎɟڂ˱ɟ΢ڂɂʎǵ˱ʄɟ͝ձ Ǔ́ͽڂɂǵ˱ڂɿɟɟˍڂ΢ʎɟ̿ɟڂ΢ɟ՟̿ɟڂʄ́ʡ˱ʄڂ΢ʡͮʎڂͮʎʡ͝մڂ˪ʡʄ̿ǵͮʡ˱ʄڂ΢ʡˍˍڂȻɟڂǵڂ˪ͽˍͮʡՈͮ͝ɟ̵ ̵̿́ɂɟ͝͝ձ ʡ̿ͮ͝հڂ΢ɟ՟ˍˍڂ˱ɟɟɎڂͮ́ڂ˪ʡʄ̿ǵͮɟڂͮʎɟڂɟΞɟ˱ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ձڂÄ՟Ξɟڂǵˍ̿ɟǵɎΰڂ˪ɟ˱ͮʡ́˱ɟɎ ͮʎɟڂɂ́˱ɂɟ̵ͮڂ́ɿڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪͝ڂɟǵ̿ˍΰڂʡ˱ڂͮʎʡ͝ڂȻ́́˅հڂǵ˱Ɏڂʡͮ՟͝ڂͮʎʡ͝ڂ˪ɟɂʎǵ˱ʡ͝˪ ͮʎǵͮڂ΢ɟڂɂǵ˱ڂͽ͝ɟڂͮ́ڂ́ͽ̿ڂǵɎΞǵ˱ͮǵʄɟձڂǓ́ͽڂɂǵ˱ڂͮʎʡ˱˅ڂ́ɿڂǵ˱ڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ڂǵ͝ڂǵ ɂ́ˍˍɟɂͮʡ́˱ڂ́ɿڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂȻɟˍ́˱ʄڂͮ́ʄɟͮʎɟ̿ձڂڂɂ́˪˪́˱ڂɟΫǵ˪̵ˍɟڂǵ̿ɟڂͮʎɟ ɟΞɟ˱ͮ͝ڂ̿ɟˍǵͮɟɎڂͮ́ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮմڂͮʎɟΰڂɿ́̿˪ڂǵڂͮ̿͝ɟǵ˪ڂȻǵ͝ɟɎڂ́˱ڂͮʎɟ ǵʄʄ̿ɟʄǵͮɟ՟͝ڂƣƣÄSձڂǆɟڂɂǵ˱ڂͽ͝ɟڂͮʎ́͝ɟڂͮ̿͝ɟǵ˪͝ڂͮ́ڂɂ̵́ΰڂɟΞɟ˱ͮ͝ڂɿ̿́˪ڂ́ˍɎ ͮ̿͝ɟǵ˪͝ڂͮ́ڂ˱ɟ΢ڂͮ̿͝ɟǵ˪͝հڂͮ̿ǵ˱͝ɿ́̿˪ʡ˱ʄڂͮʎɟ˪ڂǵˍ́˱ʄڂͮʎɟڂ΢ǵΰڂͮ́ڂͮʎɟʡ̿ڂ˱ɟ΢ ɿ́̿˪ǵͮձڂǆʎɟ˱ڂǵˍˍڂͮʎɟڂ΢́̿˅ڂʡ͝ڂɎ́˱ɟհڂ΢ɟڂɂǵ˱ڂ̿ɟ˪́Ξɟڂͮʎɟڂ́ˍɎڂͮ̿͝ɟǵ˪ڂǵ˱Ɏڂͽ͝ɟ ͮʎɟڂ˱ɟ΢ڂ́˱ɟձڂƗʎʡ͝ڂͮɟɂʎ˱ʡ̻ͽɟڂʡ͝ڂǵ̵ͮˍΰڂ˱ǵ˪ɟɎڂɂ̵́ΰՈ̿ɟ̵ˍǵɂɟձ Ɖʡ˱ɂɟڂǵڂͮ̿͝ɟǵ˪ڂǵˍ΢ǵΰ͝ڂ̿ɟ̵̿ɟ͝ɟ˱ͮ͝ڂǵڂɂ́ˍˍɟɂͮʡ́˱ڂ́ɿڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂȻɟˍ́˱ʄ ͮ́ʄɟͮʎɟ̿հڂ΢ɟڂ͝ʎ́ͽˍɎڂȻɟڂǵȻˍɟڂͮ́ڂ̿ɟ˪́Ξɟڂǵڂͮ̿͝ɟǵ˪ڂǵ͝ڂǵڂ΢ʎ́ˍɟڂ͝ǵɿɟˍΰձڂ́̿ ɟΫǵ˪̵ˍɟհڂΰ́ͽڂ͝ʎ́ͽˍɎ˱՟ͮڂȻɟڂǵˍˍ́΢ɟɎڂͮ́ڂ̿ɟ˪́Ξɟڂǵڂ ڂɟΞɟ˱ͮڂɿ̿́˪ ǵڂͮ̿͝ɟǵ˪ձڂƗʎǵͮڂ΢́ͽˍɎڂ̿ɟ͝ͽˍͮڂʡ˱ڂǵ˱ڂʡ˱ɂ́̿̿ɟɂͮڂɂǵ̿ͮڂǵͮڂͮʎɟڂɟ˱ɎհڂȻͽͮڂΰ́ͽڂɂ́ͽˍɎ ̿ɟ˪́Ξɟڂͮʎɟڂͮ̿͝ɟǵ˪ڂǵ͝ڂǵڂ΢ʎ́ˍɟհڂɟ͝͝ɟ˱ͮʡǵˍˍΰڂǵɂͮʡ˱ʄڂǵ͝ڂʡɿڂͮʎɟڂɂǵ̿ͮڂ˱ɟΞɟ̿ ɟΫʡͮ͝ɟɎձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԏԆ ǆɟڂͮ͝ǵ̿ͮڂȻΰڂ˪ǵ̿˅ʡ˱ʄڂ́ˍɎڂɟΞɟ˱ͮ͝ڂǵ͝ڂȻɟˍ́˱ʄʡ˱ʄڂͮ́ڂǵڂͮ̿͝ɟǵ˪ڂɂǵˍˍɟɎڂգΞԆդձڂÄɿڂΰ́ͽ ˅˱́΢ڂǵͮڂͮʎɟڂͮ͝ǵ̿ͮڂ́ɿڂΰ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂͮʎǵͮڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂ˪ʡʄ̿ǵͮʡ́˱͝ڂ΢ʡˍˍ ɂɟ̿ͮǵʡ˱ˍΰڂʎǵ̵̵ɟ˱ڂʡ˱ڂͮʎɟڂɿͽͮͽ̿ɟհڂʡͮڂ˪ʡʄʎͮڂȻɟڂǵڂʄ́́ɎڂʡɎɟǵڂͮ́ڂͮǵʄڂǵˍˍڂɟΞɟ˱ͮ͝ ɿ̿́˪ڂͮʎɟڂͮ͝ǵ̿ͮձڂڂͮ̿͝ɟǵ˪ڂͮǵʄڂʡ͝ڂ˱́ͮʎʡ˱ʄڂ˪́̿ɟڂͮʎǵ˱ڂǵڂ˪ɟͮǵڂ̵̵̿́ɟ̿ͮΰڂ́˱ ɟΞɟ̿ΰڂɟΞɟ˱ͮհڂʡͮ՟͝ڂǵڂɂǵͮɟʄ́̿ΰڂ΢ɟڂɂǵ˱ڂɿʡˍͮɟ̿ڂ́˱ձ ĩɟΫͮհڂɟΞɟ̿ΰͮʎʡ˱ʄڂ˱ɟɟɎ͝ڂͮ́ڂȻɟڂʡ˱ڂ̵ˍǵɂɟڂɿ́̿ڂ́ͽ̿ڂ̵̿́ʽɟɂͮ́̿͝ڂͮ́ڂʎǵ˱Ɏˍɟڂͮʎɟڂ˱ɟ΢ ͮΰ̵ɟڂ́ɿڂɟΞɟ˱ͮ͝ձڂÄɿڂʎʡʄʎڂǵΞǵʡˍǵȻʡˍʡͮΰڂʡ͝ڂɂ̿ͽɂʡǵˍڂʡ˱ڂΰ́ͽ̿ڂ͝ΰͮ͝ɟ˪հڂ́̿ڂʡɿڂΰ́ͽڂ˅˱́΢ ̿ɟȻͽʡˍɎʡ˱ʄڂ΢ʡˍˍڂͮǵ˅ɟڂ˪́̿ɟڂͮʎǵ˱ڂǵڂɂ́ͽ̵ˍɟڂ́ɿڂ˪ʡ˱ͽͮɟ͝հڂΰ́ͽڂɂ́ͽˍɎڂ̵̿́ΞʡɎɟڂǵ ͝ɟ̵ǵ̿ǵͮɟڂΞɟ̿͝ʡ́˱ڂ́ɿڂ̵̿́ʽɟɂͮ́̿͝ڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂͮʎɟڂ˱ɟ΢ڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ˅ɟɟ̵ڂͮʎɟ ́ˍɎڂ́˱ɟ͝ڂɿ́̿ڂ˱́΢ڂǵ͝ڂ΢ɟˍˍձ ǆʎɟ˱ڂɟΞɟ̿ΰͮʎʡ˱ʄڂʡ͝ڂʡ˱ڂ̵ˍǵɂɟհڂ΢ɟڂɂǵ˱ڂɎɟ̵ˍ́ΰڂ́ͽ̿ڂɂʎǵ˱ʄɟ͝ڂǵ˱Ɏڂ˱́ͮʎʡ˱ʄ ǵɂͮͽǵˍˍΰڂǵˍͮɟ̿͝ձڂŴ̿́Ɏͽɂͮʡ́˱ڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮ͝ʡˍˍڂͮǵʄʄɟɎڂ́˱ڂͮʎɟڂΞԆڂͮ̿͝ɟǵ˪ڂɿ́̿ ˱́΢հڂǵ˱Ɏڂ́ͽ̿ڂ́ˍɎڂ̵̿́ʽɟɂͮ́̿͝ڂͮ͝ʡˍˍڂ΢́̿˅ڂǵ͝ڂȻɟɿ́̿ɟձ ĩ́΢ڂʡͮ՟͝ڂͮʡ˪ɟڂɿ́̿ڂͮʎɟڂǵɂͮͽǵˍڂ˪ʡʄ̿ǵͮʡ́˱ձڂ͝ڂˍ́˱ʄڂǵ͝ڂ˱ɟ΢ڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂɂ́˪ʡ˱ʄ ʡ˱ڂͮʎɟڂΞԆڂͮ̿͝ɟǵ˪հڂ΢ɟ՟ˍˍڂ˅ɟɟ̵ڂ̿ͽ˱˱ʡ˱ʄڂ́ͽ̿ڂ˪ʡʄ̿ǵͮʡ́˱ڂ͝ɂ̿ʡ̵ͮձڂƗʎʡ͝ڂ͝ɂ̿ʡ̵ͮڂ΢ʡˍˍ ͮǵ˅ɟڂǵˍˍڂɟΞɟ˱ͮ͝ڂɿ̿́˪ڂͮʎɟڂΞԆڂͮ̿͝ɟǵ˪հڂͮ̿ǵ˱͝ɿ́̿˪ڂͮʎɟ˪ڂͮ́ڂ˱ɟ΢ڂɟΞɟ˱ͮ͝հڂǵ˱Ɏ Ɏʡ̵͝ǵͮɂʎڂͮʎɟ˪ڂǵʄǵʡ˱ڂ́˱ڂǵڂ˱ɟ΢ڂͮ̿͝ɟǵ˪ڂɂǵˍˍɟɎڂΞԇձڂǆɟڂ˪ͽͮ͝ڂɟ˱͝ͽ̿ɟڂͮʎǵͮڂ́˱ˍΰ ́ͽ̿ڂ˱ɟ΢ˍΰڂǵɎɎɟɎڂ̵̿́ʽɟɂͮ́̿͝ڂʎǵ˱ɎˍɟڂɟΞɟ˱ͮ͝ڂɿ̿́˪ڂͮʎʡ͝ڂͮ̿͝ɟǵ˪հڂǵ˱Ɏڂ˱́ͮڂͮʎɟ ɟΫʡͮ͝ʡ˱ʄڂ̿ɟǵɂͮ́̿͝ڂ́̿ڂ̵̿́ʽɟɂͮ́̿͝ձ ǆʎɟ˱ڂ́ͽ̿ڂ͝ɂ̿ʡ̵ͮڂʎǵ͝ڂʎǵ˱ɎˍɟɎڂǵˍˍڂɟΞɟ˱ͮ͝հڂ΢ɟ՟ˍˍڂɿʡ˱ǵˍˍΰڂ˪ǵ˅ɟڂͮʎɟڂ͝΢ʡͮɂʎڂ́͝ ͮʎǵͮڂ˱ɟ΢ڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂ˱́΢ڂɎʡ̵͝ǵͮɂʎɟɎڂ́˱ڂͮʎɟڂΞԇڂͮ̿͝ɟǵ˪հڂǵ˱Ɏڂ˪ǵ˅ɟڂ͝ͽ̿ɟ ͮʎǵͮڂǵˍˍڂ̿ɟǵɂͮ́̿͝ڂǵ˱Ɏڂ̵̿́ʽɟɂͮ́̿͝ڂ˱́΢ڂ΢́̿˅ڂ΢ʡͮʎڂͮʎɟڂΞԇڂͮ̿͝ɟǵ˪ڂʡ˱ͮ͝ɟǵɎڂ́ɿ ͮʎɟڂ́ˍɎڂ́˱ɟձ Ä˱ڂͮʎɟڂɟ˱Ɏհڂ΢ɟڂɂǵ˱ڂɎɟˍɟͮɟڂͮʎɟڂ́ˍɎڂɟΞɟ˱ͮ͝ڂ͝ʡ˱ɂɟڂͮʎɟΰڂʎǵΞɟڂȻɟɟ˱ڂ˪́ΞɟɎڂǵ˱Ɏ ̿ɟ̵ˍǵΰɟɎհڂǵˍˍڂ΢ʎʡˍɟڂͮʎɟڂ́ˍɎڂ͝ΰͮ͝ɟ˪ڂ΢ǵ͝ڂͮ͝ʡˍˍڂ̿ͽ˱˱ʡ˱ʄձ Ɨʎʡ͝ڂʡ͝ڂȻΰڂ˱́ڂ˪ɟǵ˱͝ڂǵ˱ڂɟǵ͝ΰڂͮǵ͝˅ڂͮ́ڂɎ́ڂǵ˱Ɏڂʡ˱ڂɿǵɂͮհڂ̿ɟʄڂǓ́ͽ˱ʄڂɟΞɟ˱ڂɂǵˍˍ͝ ʡͮڂգͮʎɟڂ˱ͽɂˍɟǵ̿ڂ̵́ͮʡ́˱ڂ́ɿڂΞɟ̿͝ʡ́˱ʡ˱ʄդձڂÄͮ՟͝ڂǵڂ̵́΢ɟ̿ɿͽˍڂ̵ǵͮͮɟ̿˱հڂȻͽͮڂΰ́ͽڂ˱ɟɟɎ ǵڂΞɟ̿ΰڂʄ́́Ɏڂ̿ɟǵ́͝˱ڂͮ́ڂɟΞɟ˱ڂɂ́˱͝ʡɎɟ̿ڂʡͮձڂˍ́͝հڂ˱́ͮɟڂͮʎǵͮڂͮʎɟڂɟΞɟ˱ͮՈ́͝ͽ̿ɂʡ˱ʄ ̵ǵɂ˅ǵʄɟڂ΢ɟ՟̿ɟڂͽ͝ʡ˱ʄڂɎ́ɟ͝˱՟ͮڂȻˍ́ɂ˅ڂΰ́ͽڂɿ̿́˪ڂɎ́ʡ˱ʄڂͮʎʡ͝հڂȻͽͮڂʡͮڂǵˍ́͝ڂɎ́ɟ͝˱՟ͮ ̵̿́ΞʡɎɟڂǵڂɿ̿ǵ˪ɟ΢́̿˅ڂͮ́ڂʎɟˍ̵ڂΰ́ͽڂ΢ʡͮʎڂʡͮձڂÄɿڂΰ́ͽ՟̿ɟڂɎ́ʡ˱ʄڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ Ԇԏԇ ˪ʡʄ̿ǵͮʡ́˱͝հڂΰ́ͽ՟ˍˍڂʎǵΞɟڂͮ́ڂ΢̿ʡͮɟڂǵڂ˪ʡʄ̿ǵͮʡ́˱ڂ͝ɂ̿ʡ̵ͮڂͮǵʡˍ́̿ɟɎڂͮ́ڂΰ́ͽ̿ڂ˱ɟɟɎ͝ձ ǆʡͮʎڂǵˍˍڂ́ɿڂͮʎǵͮڂȻɟʡ˱ʄڂ͝ǵʡɎհڂͮʎɟڂ˪́ͮ͝ڂʡ˪̵́̿ͮǵ˱ͮڂͮʎʡ˱ʄڂͮ́ڂ˅ɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂʡ͝ ͮʎǵͮڂʡͮ՟͝ڂȻɟͮͮɟ̿ڂͮ́ڂ̵̿ɟΞɟ˱ͮڂͮʎǵ˱ڂͮ́ڂɂͽ̿ɟڂ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂɟΞɟ˱ͮڂΞɟ̿͝ʡ́˱ʡ˱ʄձ Ɖ́˪ɟͮʡ˪ɟ͝ڂʡͮ՟͝ڂȻɟͮͮɟ̿ڂͮ́ڂɂ̿ɟǵͮɟڂ˱ɟ΢ڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ˱ɟ΢ڂ̵̿́ʽɟɂͮ́̿͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿ ͮ̿ΰʡ˱ʄڂͮ́ڂΞɟ̿͝ʡ́˱ڂ́̿ڂ˪ʡʄ̿ǵͮɟڂɟΞɟ˱ͮ͝ڂͮ́ڂ˱ɟ΢ڂͮ̿͝ɟǵ˪͝ձڂÄɿڂͮʎɟ̿ɟڂǵ̿ɟڂͮ́́ڂ˪ǵ˱ΰ ɂʎǵ˱ʄɟ͝ڂȻɟͮ΢ɟɟ˱ڂͮʎɟڂ́ˍɎڂǵ˱Ɏڂ˱ɟ΢ڂΞɟ̿͝ʡ́˱ڂ́ɿڂǵڂ̵͝ɟɂʡɿʡɂڂɟΞɟ˱ͮհڂʡͮڂɂ́ͽˍɎڂȻɟ ǵ˱ڂʡ˱Ɏʡɂǵͮ́̿ڂͮʎǵͮڂΰ́ͽ՟̿ɟڂȻɟͮͮɟ̿ڂ́ɿɿڂˍɟǵΞʡ˱ʄڂͮʎɟڂ́ˍɎڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂͮʎɟʡ̿ ʎǵ˱Ɏˍɟ̿͝ڂǵ˱Ɏڂͮ͝ǵ̿ͮڂ΢ʡͮʎڂǵڂɂˍɟǵ˱Բɟ̿Գڂ͝ˍǵͮɟձ ˍ́͝հڂͮ̿ΰڂͮ́ڂ˅ɟɟ̵ڂɟΞɟ˱ͮ͝ڂ͝˪ǵˍˍձڂÄͮ՟͝ڂȻɟͮͮɟ̿ڂͮ́ڂʎǵΞɟڂ͝ɟΞɟ̿ǵˍڂ̵͝ɟɂʡɿʡɂڂɟΞɟ˱ͮ͝ ˍʡ˅ɟڂ ڂǵ˱Ɏڂ ڂʡ˱ͮ͝ɟǵɎڂ́ɿ ձڂƗʎɟڂ˪́̿ɟڂʄ̿́ͽ˱Ɏڂɂ́Ξɟ̿ɟɎڂȻΰڂǵ˱ڂɟΞɟ˱ͮհڂͮʎɟڂ˪́̿ɟڂˍʡ˅ɟˍΰ ΰ́ͽ՟ˍˍڂʎǵΞɟڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂɂ́˪̵ˍɟΫڂΞɟ̿͝ʡ́˱ʡ˱ʄڂ̵̿́Ȼˍɟ˪͝ڂʡ˱ڂͮʎɟڂɿͽͮͽ̿ɟձ ʡ˱ǵˍˍΰհڂ˅ɟɟ̵ڂ̿ɟˍɟΞǵ˱ͮڂɎǵͮǵڂ́˱ڂɟΞɟ˱ͮ͝հڂɟΞɟ˱ڂ΢ʎɟ˱ڂʡͮڂ͝ɟɟ˪͝ڂˍʡ˅ɟڂͮʎǵͮڂɎǵͮǵ ΢ʡˍˍڂ˱ɟΞɟ̿ڂɂʎǵ˱ʄɟձڂ́̿ڂɟΫǵ˪̵ˍɟհڂ͝ʎʡ̵̵ʡ˱ʄڂɂ́ͮ͝͝ڂ˪ʡʄʎͮڂǵˍ΢ǵΰ͝ڂʎǵΞɟڂǵڂԍِ ͮǵΫڂ̿ǵͮɟհڂȻͽͮڂʡͮ՟͝ڂͮ͝ʡˍˍڂΞǵˍͽǵȻˍɟڂͮ́ڂͮ́̿͝ɟڂͮʎǵͮڂɎǵͮǵڂ΢ʡͮʎڂͮʎɟڂɟΞɟ˱ͮձڂÄ˪ǵʄʡ˱ɟڂʡɿ ͮʎǵͮڂ̿ͽˍɟڂɂʎǵ˱ʄɟɎڂ́͝˪ɟ΢ʎɟ̿ɟڂʡ˱ڂͮʎɟڂɿͽͮͽ̿ɟڂǵ˱Ɏڂΰ́ͽڂ΢ɟ̿ɟڂɎ́ʡ˱ʄڂǵˍˍڂͮǵΫ ɂǵˍɂͽˍǵͮʡ́˱͝ڂʡ˱ڂ̵̿́ʽɟɂͮ́̿͝ڂͮʎɟ˪͝ɟˍΞɟ͝նڂΰ́ͽڂ΢́ͽˍɎ˱՟ͮڂȻɟڂǵȻˍɟڂͮ́ڂɂ́̿̿ɟɂͮˍΰ ̿ɟȻͽʡˍɎڂΰ́ͽ̿ڂͮ͝ǵͮɟڂʡɿڂͮʎɟڂ́ˍɎڂͮǵΫڂ̿ǵͮɟڂ͝ʎ́ͽˍɎڂȻɟڂǵ̵̵ˍʡɟɎڂͮ́ڂ́ˍɎڂ́̿Ɏɟ̿͝ڂǵ˱Ɏ ͮʎɟڂ˱ɟ΢ڂ̿ǵͮɟڂͮ́ڂ˱ɟ΢ڂ́˱ɟ͝ձ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ Ԇԏԉ ڂɂ́˪˪́˱ڂ̵ʡͮɿǵˍˍڂΰ́ͽڂ˱ɟɟɎڂͮ́ڂ΢ǵͮɂʎڂ́ͽͮڂɿ́̿ڂʡ˱ڂͮʎ́͝ɟڂɂǵ͝ɟ͝ڂʡ͝ڂͮʎǵͮ ̵̿́ʽɟɂͮ́̿͝ڂͮ͝ǵ̿ͮڂͮ́ڂʎǵΞɟڂͮʡ˪ɟՈ̵͝ɟɂʡɿʡɂڂɂ́˱Ɏʡͮʡ́˱͝մ Ǔ́ͽ՟̿ɟڂʄ́ʡ˱ʄڂɎ́΢˱ڂǵڂΞɟ̿ΰڂɎɟɟ̵ڂ̿ǵȻȻʡͮڂʎ́ˍɟڂʡɿڂΰ́ͽڂͮ͝ǵ̿ͮڂͮ́ڂɎ́ڂͮʡ˪ɟՈ ͝ɟ˱͝ʡͮʡΞɟڂ̵̿́ʽɟɂͮʡ́˱͝ձڂÄͮڂ΢́ͽˍɎڂʎǵΞɟڂȻɟɟ˱ڂ˪ͽɂʎڂɟǵ͝ʡɟ̿ڂͮ́ڂʎǵΞɟڂǵΞ́ʡɎɟɎ ͮʎʡ͝ڂΞɟ̿͝ʡ́˱ʡ˱ʄڂ̵̿́Ȼˍɟ˪ڂǵˍͮ́ʄɟͮʎɟ̿ڂǵ˱Ɏڂͮ́̿͝ɟڂͮʎɟڂǃƗڂ̵ɟ̿ɂɟ˱ͮǵʄɟڂ΢ʡͮʎڂͮʎɟ ɟΞɟ˱ͮմ


Ԇԍձڂ^Ξɟ˱ͮڂǃɟ̿͝ʡ́˱ʡ˱ʄ ԆԏԊ Hʎǵ˱ɂɟ͝ڂǵ̿ɟڂΰ́ͽڂ΢́˱՟ͮڂȻɟڂǵȻˍɟڂͮ́ڂǵΞ́ʡɎڂɟΞɟ˱ͮڂΞɟ̿͝ʡ́˱ʡ˱ʄڂɂ́˪̵ˍɟͮɟˍΰձ Čɟɟ̵ڂɂǵˍ˪ڂǵ˱Ɏڂ˅˱́΢ڂǵȻ́ͽͮڂͮʎɟڂͮ́́ˍ͝ڂǵΞǵʡˍǵȻˍɟڂͮ́ڂͮǵɂ˅ˍɟڂͮʎɟڂ̵̿́Ȼˍɟ˪ձڂĖʡ˅ɟڂÄ ͝ǵʡɎڂǵͮڂͮʎɟڂͮ͝ǵ̿ͮڂ́ɿڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿մڂͮʎɟڂ̵̿́Ȼˍɟ˪ڂ́ɿڂɟΞɟ˱ͮڂΞɟ̿͝ʡ́˱ʡ˱ʄڂʡ͝ ǵˍ̿ɟǵɎΰڂ́͝ˍΞɟɎձڂǓ́ͽڂʽͽͮ͝ڂ˱ɟɟɎڂͮ́ڂʡɎɟ˱ͮʡɿΰڂͮʎɟڂ̿ʡʄʎͮڂ́͝ˍͽͮʡ́˱ڂɿ́̿ڂΰ́ͽ̿ ̵͝ɟɂʡɿʡɂڂ͝ʡͮͽǵͮʡ́˱ձ


ԆԎձڂƉ˱ǵ̵͝ʎ́ͮͮʡ˱ʄ Ԇԏԋ ڂ̵̿́Ȼˍɟ˪ڂΰ́ͽڂ͝ʎ́ͽˍɎڂ̿ǵ̿ɟˍΰڂɎɟǵˍڂ΢ʡͮʎڂԲͮʎ́ͽʄʎڂ΢́̿ͮʎڂɎʡ͝ɂͽ͝͝ʡ˱ʄԳڂʡ͝ڂɟΞɟ˱ͮ ͝˱ǵ̵͝ʎ́ͮͮʡ˱ʄձڂÄ˱ڂ́͝˪ɟڂɂǵ͝ɟ͝հڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂȻɟɂ́˪ɟڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟ Ȼ́ͮͮˍɟ˱ɟɂ˅͝ڂȻɟɂǵͽ͝ɟڂ́ɿڂͮʎɟڂ˱ͽ˪Ȼɟ̿ڂ́ɿڂɟΞɟ˱ͮ͝ڂͮʎɟΰڂʎǵΞɟڂͮ́ڂˍ́ǵɎڂʡ˱ ˪ɟ˪́̿ΰձڂÄɿڂͮʎɟڂɟΞɟ˱ͮڂͮ̿͝ɟǵ˪ڂǵ́͝͝ɂʡǵͮɟɎڂ΢ʡͮʎڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂȻɟɂ́˪ɟ͝ ͮ́́ڂˍǵ̿ʄɟհڂΰ́ͽ̿ڂɂ́Ɏɟڂ˪ʡʄʎͮڂȻɟڂ͝ˍ́΢ɟɎڂɎ́΢˱ڂȻΰڂʡͮձ Äڂ΢ǵ˱ͮڂͮ́ڂ˪ǵ˅ɟڂɂˍɟǵ̿ڂͽ̵ɿ̿́˱ͮڂͮʎǵͮڂ͝˱ǵ̵͝ʎ́ͮͮʡ˱ʄڂ͝ʎ́ͽˍɎڂȻɟڂΰ́ͽ̿ڂˍǵͮ͝ڂ̿ɟ́̿ͮ͝ ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂ́͝ˍΞʡ˱ʄڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟڂ̵̿́Ȼˍɟ˪͝նڂͮʎɟ̿ɟڂǵ̿ɟڂ́ͮʎɟ̿ڂ΢ǵΰ͝ڂͮ́ Ɏɟǵˍڂ΢ʡͮʎڂͮʎɟ͝ɟڂʡ͝͝ͽɟ͝ڂ΢ʡͮʎ́ͽͮڂ̿ɟˍΰʡ˱ʄڂ́˱ڂ͝˱ǵ̵͝ʎ́ͮ͝ձڂÄ˱ڂɿǵɂͮհڂͮʎ́͝ɟ ́͝ˍͽͮʡ́˱͝ڂǵ̿ɟڂ̵̿́ȻǵȻˍΰڂǵˍ΢ǵΰ͝ڂ̵̿ɟɿɟ̿ǵȻˍɟհڂ́͝ڂˍɟͮ՟͝ڂɂ́Ξɟ̿ڂͮʎɟ˪ڂɿʡ̿ͮ͝ձ Ɨ́ڂͮ͝ǵ̿ͮհڂ΢ɟڂ͝ʎ́ͽˍɎڂɎɟͮɟ̿˪ʡ˱ɟڂ΢ʎǵͮڂգǵ˱ڂɟΫɂɟ͝͝ʡΞɟڂ˱ͽ˪Ȼɟ̿ڂ́ɿڂɟΞɟ˱ͮ͝դڂʡ͝ ΢ʡͮʎʡ˱ڂͮʎɟڂɂ́˱ͮɟΫͮڂ́ɿڂǵڂ͝ʡ˱ʄˍɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂڂɿɟ΢ڂʎͽ˱Ɏ̿ɟɎڂɟΞɟ˱ͮ͝ڂʡ͝ ɿʡ˱ɟնڂʡɿڂ΢ɟ՟̿ɟڂ̵͝ɟǵ˅ʡ˱ʄڂ́ɿڂͮʎ́ͽ͝ǵ˱Ɏ͝հڂ΢ɟڂ͝ʎ́ͽˍɎڂͮ͝ǵ̿ͮڂͮ́ڂ΢́̿̿ΰձ ĩɟΫͮհڂ΢ɟڂ͝ʎ́ͽˍɎڂɎɟ͝ʡʄ˱ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟ͝ڂʡ˱ڂǵڂ΢ǵΰڂͮʎǵͮڂͮʎɟΰڂ΢́˱՟ͮ ǵɂɂͽ˪ͽˍǵͮɟڂǵ˱ڂʡ˱ɿʡ˱ʡͮɟڂǵ˪́ͽ˱ͮڂ́ɿڂɟΞɟ˱ͮ͝ڂ́Ξɟ̿ڂͮʡ˪ɟձڂǆɟڂ͝ʎ́ͽˍɎڂɎɟ͝ʡʄ˱ ͮʎɟ˪ڂ́͝ڂͮʎǵͮڂͮʎɟΰڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂǵڂɿʡ˱ʡͮɟڂ̵̿́ɂɟ͝͝ձڂڂɂǵ̿ͮڂʡ͝ڂͮʎɟڂ̵ɟ̿ɿɟɂͮ ɟΫǵ˪̵ˍɟմڂʡͮ՟͝ڂǵڂ̵̿́ɂɟ͝͝ڂ΢ʡͮʎڂǵڂɂˍɟǵ̿ڂͮ͝ǵ̿ͮڂǵ˱Ɏڂɟ˱Ɏնڂǵɿͮɟ̿ڂʡͮ՟͝ڂɂʎɟɂ˅ɟɎڂ́ͽͮհڂʡͮ ΢́˱՟ͮڂʄ̿́΢ڂǵ˱ΰڂɿͽ̿ͮʎɟ̿ձ


ԆԎձڂƉ˱ǵ̵͝ʎ́ͮͮʡ˱ʄ Ԇԏԍ ġ́̿ɟ́Ξɟ̿հڂʡͮ՟͝ڂ̿ɟǵ́͝˱ǵȻˍɟڂͮ́ڂǵ͝͝ͽ˪ɟڂͮʎǵͮڂǵڂɂǵ̿ͮڂ΢ʡˍˍڂ˱ɟΞɟ̿ڂǵɂɂͽ˪ͽˍǵͮɟ ˪́̿ɟڂͮʎǵ˱ڂǵڂɿɟ΢ڂʎͽ˱Ɏ̿ɟɎڂɟΞɟ˱ͮ͝ڂɎͽ̿ʡ˱ʄڂʡͮ͝ڂˍʡɿɟڂɂΰɂˍɟհڂ́͝ڂ΢ɟ՟̿ɟڂ͝ǵɿɟڂͮ́ڂ͝ǵΰ ́ͽ̿ڂɂǵ̿ͮڂ΢́˱՟ͮڂʄʡΞɟڂͽ͝ڂǵ˱ΰڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟڂ̵̿́Ȼˍɟ˪͝ձڂÄɿհڂ́˱ڂͮʎɟڂ́ͮʎɟ̿ڂʎǵ˱Ɏհ ΢ɟ՟̿ɟڂ˪́Ɏɟˍˍʡ˱ʄڂǵڂˍ́ʄڂ́ɿڂǵˍˍڂɂǵ̿ͮ͝ڂǵ͝ڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂͮʎʡ˱ʄ͝ڂ˪ʡʄʎͮڂʄɟͮ ͽʄˍΰձڂȻ́Ξɟڂǵˍˍհڂͮʎʡ͝ڂ͝ʎ́ͽˍɎڂȻɟڂǵڂ΢ǵ̿˱ʡ˱ʄڂ͝ʡʄ˱ڂͮ́ڂ̿ɟɂ́˱͝ʡɎɟ̿ڂͮʎɟ ǵ̿ɂʎʡͮɟɂͮͽ̿ɟڂ́ɿڂͮʎǵͮڂ̵ǵ̿ͮڂ́ɿڂΰ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ձڂˍ́͝հڂ˅ɟɟ̵ڂʡ˱ڂ˪ʡ˱Ɏڂͮʎǵͮ ǵʄʄ̿ɟʄǵͮɟڂ̵ǵ̿ͮʡǵˍ͝ڂǵ̿ɟڂͮ͝ʡˍˍڂ̵ǵ̿ͮڂ́ɿڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂǵ˱Ɏڂͮʎǵͮڂ̵͝ˍʡͮͮʡ˱ʄڂ͝ͽɂʎ ɂ́˪̵ˍɟΫڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂ΢́ͽˍɎڂɿǵɂɟڂͮʎɟڂ͝ǵ˪ɟڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟڂʡ͝͝ͽɟ͝ձ ʡ˱ǵˍˍΰհڂ΢ɟڂ͝ʎ́ͽˍɎڂȻɟڂ΢ǵ̿ΰڂ˱́ͮڂͮ́ڂɎ́ڂǵ˱ΰڂɟΫ̵ɟ˱͝ʡΞɟڂ̵́ɟ̿ǵͮʡ́˱͝ڂ΢ʎɟ˱ ǵ̵̵ˍΰʡ˱ʄڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ̿ɟɂ́˱ͮ͝ʡͮͽͮʡ˱ʄڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂ@́ͮͮˍɟ˱ɟɂ˅͝ڂɂ́ͽˍɎ ʄ́ڂɿ̿́˪ڂɟΫ̵ɟ˱͝ʡΞɟڂ˪ǵͮʎɟ˪ǵͮʡɂǵˍڂ̵́ɟ̿ǵͮʡ́˱͝ڂͮ́ڂʎǵ˱Ɏˍʡ˱ʄڂÄՄľڂՌڂ΢ʎʡɂʎ ͝ʎ́ͽˍɎڂɎɟɿʡ˱ʡͮɟˍΰڂȻɟڂǵΞ́ʡɎɟɎڂǵͮڂǵˍˍڂɂ́ͮ͝͝ڂʡ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝Ԩڂʡ˪ڂͮ́ڂ˪́Ξɟ ͮʎ́͝ɟڂ̵ǵ̿ͮ͝ڂ́ͽͮ͝ʡɎɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂǵ˱Ɏڂ́˱ˍΰڂ˅ɟɟ̵ڂ͝ʡ˪̵ˍɟڂɎǵͮǵڂʡ˱ڂʡͮձ Äɿڂǵˍˍڂɟˍ͝ɟڂɿǵʡˍ͝հڂͮʎɟ̿ɟ՟͝ڂͮ͝ʡˍˍڂͮʎɟڂ̵́ͮʡ́˱ڂ́ɿڂ͝˱ǵ̵͝ʎ́ͮͮʡ˱ʄձڂƗʎɟڂʡɎɟǵڂʡ͝˱՟ͮ Ɏʡɿɿʡɂͽˍͮմڂͮǵ˅ɟڂǵڂ͝˱ǵ̵͝ʎ́ͮڂ́ɿڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ՟͝ڂͮ͝ǵͮɟڂǵ˱Ɏڂͮ́̿͝ɟڂʡͮڂʡ˱ڂͮʎɟ ɎǵͮǵȻǵ͝ɟձڂƗʎɟڂ˱ɟΫͮڂͮʡ˪ɟڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ڂ̿ɟͮ̿ʡɟΞɟɎհڂʡͮ՟ˍˍڂͮ͝ǵ̿ͮڂɿ̿́˪ڂͮʎǵͮ ͝˱ǵ̵͝ʎ́ͮڂǵ˱Ɏڂ́˱ˍΰڂǵ̵̵ˍΰڂɟΞɟ˱ͮ͝ڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂǵɿͮɟ̿ڂͮʎɟڂ͝˱ǵ̵͝ʎ́ͮڂ΢ǵ͝ ͮǵ˅ɟ˱ձ Ɖ˱ǵ̵͝ʎ́ͮͮʡ˱ʄհڂǵ˱Ɏڂͮʎͽ͝ڂ͝ɟ̿ʡǵˍʡφʡ˱ʄڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂɂ́˪ɟ͝ڂ΢ʡͮʎڂͮʎɟ ͝ǵ˪ɟڂɂʎǵˍˍɟ˱ʄɟ͝ڂǵ͝ڂ͝ɟ̿ʡǵˍʡφʡ˱ʄڂǵ˱ڂɟΞɟ˱ͮڂԲ́̿ڂǵ˱ΰڂ˅ʡ˱Ɏڂ́ɿڂɂˍǵ͝͝Գմڂΰ́ͽڂɂǵ˱՟ͮ ˪ǵ˅ɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂΰ́ͽ̿ڂɂͽ̿̿ɟ˱ͮڂʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱ڂ΢ʡͮʎ́ͽͮڂͮǵ˅ʡ˱ʄڂǵˍˍ ̵̿ɟΞʡ́ͽ͝ˍΰՈͮ́̿͝ɟɎڂΞɟ̿͝ʡ́˱͝ڂʡ˱ͮ́ڂǵɂɂ́ͽ˱ͮձڂƗʎʡ͝ڂ̿ɟ͝ͽˍͮ͝ڂʡ˱ڂ̵̿́Ȼˍɟ˪͝ڂˍʡ˅ɟ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂΞɟ̿͝ʡ́˱ʡ˱ʄհڂ΢ʎʡɂʎڂɂǵ˱ڂȻɟɂ́˪ɟڂɂ́˪̵ˍɟΫڂ́Ξɟ̿ڂͮʡ˪ɟձڂǆʎʡˍɟ ̵̿ɟΞʡ́ͽ͝ˍΰڂ́˱ˍΰڂ́ͽ̿ڂɟΞɟ˱ͮ͝ڂ΢ɟ̿ɟڂͮʎɟڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎհڂ΢ɟڂ˱́΢ڂǵˍ́͝ڂ˱ɟɟɎڂͮ́ ɂǵ̿ɟɿͽˍˍΰڂͮʎʡ˱˅ڂǵȻ́ͽͮڂ˪ǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ձ


ԆԎձڂƉ˱ǵ̵͝ʎ́ͮͮʡ˱ʄ ԆԏԎ Ä˱ڂǵˍˍڂɿǵʡ̿˱ɟ͝͝հڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂǵ̿ɟڂǵڂˍʡͮͮˍɟڂˍɟ͝͝ڂɂ́˪̵ˍɟΫڂɂ́˪̵ǵ̿ɟɎڂͮ́ ɟΞɟ˱ͮ͝ڂ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂΞɟ̿͝ʡ́˱ʡ˱ʄմڂΰ́ͽڂɂ́ͽˍɎڂǵˍ΢ǵΰ͝ڂͮʎ̿́΢ڂǵ΢ǵΰڂǵ˱ڂ́ˍɎ ͝˱ǵ̵͝ʎ́ͮհڂ̿ɟɂ́˱ͮ͝ʡͮͽͮɟڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂɿ̿́˪ڂ͝ɂ̿ǵͮɂʎڂǵ˱Ɏڂɂ̿ɟǵͮɟڂǵڂ˱ɟ΢ ͝˱ǵ̵͝ʎ́ͮձڂƗʎʡ͝ڂ˪ɟǵ˱͝ڂΰ́ͽ՟Ɏڂ˱ɟɟɎڂǵڂɎɟɎʡɂǵͮɟɎڂ̿ɟȻͽʡˍɎڂͮ͝ɟ̵ڂɎͽ̿ʡ˱ʄ Ɏɟ̵ˍ́ΰ˪ɟ˱ͮ͝ڂɿ́̿ڂ͝˱ǵ̵͝ʎ́ͮͮɟɎڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝հڂ΢ʎʡɂʎڂʡ˱ڂͮͽ̿˱ڂǵɎɎ͝ڂǵڂ˱ɟ΢ ˍǵΰɟ̿ڂ́ɿڂɂ́˪̵ˍɟΫʡͮΰձ ˍˍڂͮʎǵͮڂͮ́ڂ͝ǵΰڂͮʎǵͮڂ͝˱ǵ̵͝ʎ́ͮͮʡ˱ʄڂʡ͝ڂ̿ǵ̿ɟˍΰڂͮʎɟڂ́͝ˍͽͮʡ́˱ڂͮ́ڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟ ̵̿́Ȼˍɟ˪͝ձڂƉͮʡˍˍհڂɿ́̿ڂɂ́˪̵ˍɟͮɟ˱ɟ͝͝ڂ͝ǵ˅ɟհڂʡͮ՟͝ڂ΢́̿ͮʎڂ˪ɟ˱ͮʡ́˱ʡ˱ʄڂͮʎǵͮڂʡͮڂʡ͝ڂǵ˱ ̵́ͮʡ́˱ձ Ɖ́ڂ΢ʡͮʎڂǵˍˍڂͮʎ́͝ɟڂɂǵΞɟǵͮ͝ڂǵ˱ɎڂɎʡ͝ɂˍǵʡ˪ɟ̿͝հڂˍɟͮ՟͝ڂˍ́́˅ڂǵͮڂʎ́΢ڂͮ́ڂͽ͝ɟ ͝˱ǵ̵͝ʎ́ͮ͝ڂʡ˱ڂ̵̿ǵɂͮʡɂɟձڂƗǵ˅ʡ˱ʄڂǵڂ͝˱ǵ̵͝ʎ́ͮڂ́ɿڂǵ˱ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂʡ͝ڂǵ͝ڂɟǵ͝ΰ ǵ͝ڂɂǵˍˍʡ˱ʄڂ́˱ɟڂ˪ɟͮʎ́Ɏڂ́˱ڂʡͮմ ǆʎɟ˱ڂǵ˱Ɏڂ΢ʎɟ̿ɟڂΰ́ͽ՟̿ɟڂͮǵ˅ʡ˱ʄڂ͝˱ǵ̵͝ʎ́ͮ͝ڂʡ͝ڂͽ̵ڂͮ́ڂΰ́ͽձڂǓ́ͽڂɂǵ˱ڂ˪ǵ˅ɟڂɎǵʡˍΰ ͝˱ǵ̵͝ʎ́ͮ͝ڂ́ɿڂǵˍˍڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂǵ͝ڂǵڂɂ̿́˱ڂʽ́Ȼհڂ́̿ڂΰ́ͽڂɂ́ͽˍɎڂ͝ɟͮڂͽ̵ڂΞɟ̿ΰ ̵͝ɟɂʡɿʡɂڂͮ̿ʡʄʄɟ̿͝ڂɿ́̿ڂʡ˱ɎʡΞʡɎͽǵˍڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ձڂǓ́ͽ̿ڂͮ̿͝ǵͮɟʄΰڂ͝ʎ́ͽˍɎڂȻɟ ʄͽʡɎɟɎڂȻΰڂͮʎɟڂ̵̿́ʽɟɂͮ՟͝ڂ˱ɟɟɎ͝ձ


ԆԎձڂƉ˱ǵ̵͝ʎ́ͮͮʡ˱ʄ Ԇԏԏ Ɨʎɟ̿ɟڂǵ̿ɟڂͮ΢́ڂ˪ɟͮʎ́Ɏ͝ڂΰ́ͽڂɂǵ˱ڂʡ˪̵ˍɟ˪ɟ˱ͮڂ́˱ڂΰ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂͮ́ڂɎɟǵˍ ΢ʡͮʎڂͮʎɟڂΞɟ̿͝ʡ́˱ʡ˱ʄڂʡ͝͝ͽɟմڂ ڂǵ˱Ɏڂ մ @ΰڂʡ˪̵ˍɟ˪ɟ˱ͮʡ˱ʄڂͮʎɟ͝ɟڂ˪ɟͮʎ́Ɏ͝հڂΰ́ͽڂɂǵ˱ڂ˪ǵ˅ɟڂɂʎǵ˱ʄɟ͝ڂͮ́ڂͮʎɟڂ̵ǵΰˍ́ǵɎ ΢ʎɟ˱ڂ͝ɟ̿ʡǵˍʡφʡ˱ʄڂǵ˱ɎڂɎɟ͝ɟ̿ʡǵˍʡφʡ˱ʄڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝հڂʽͽͮ͝ڂˍʡ˅ɟڂ΢ɟ՟̿ɟڂͽ͝ɟɎڂͮ́ ΢ʎɟ˱ڂΞɟ̿͝ʡ́˱ʡ˱ʄڂɟΞɟ˱ͮ͝ձ Ɨ́ڂ͝ͽ˪˪ǵ̿ʡφɟմڂ͝˱ǵ̵͝ʎ́ͮ͝ڂͮʎɟ˪͝ɟˍΞɟ͝ڂǵ̿ɟ˱՟ͮڂɎʡɿɿʡɂͽˍͮڂͮ́ڂͽ͝ɟհڂȻͽͮڂ̿ǵ̿ɟˍΰڂǵ̿ɟ ͮʎɟΰڂͮʎɟڂȻɟͮ͝ڂ́͝ˍͽͮʡ́˱ڂɿ́̿ڂ̵ɟ̿ɿ́̿˪ǵ˱ɂɟڂ̵̿́Ȼˍɟ˪͝ձڂÄͮ՟͝ڂʄ́́Ɏڂͮ́ڂ˅˱́΢ڂͮʎɟΰ ǵ̿ɟڂǵΞǵʡˍǵȻˍɟڂǵ˱Ɏڂʎ́΢ڂͮʎɟΰڂ΢́̿˅հڂȻͽͮڂΰ́ͽ՟ˍˍڂ̿ǵ̿ɟˍΰڂ˱ɟɟɎڂͮʎɟ˪ձ


Ԇԏձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ԆԏԐ Ɨʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅հڂ΢ɟ՟Ξɟڂǵ̵̵̿́ǵɂʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ˪ǵʡ˱ˍΰڂɿ̿́˪ڂǵ ͝ʡ˱ʄˍɟڂǵ̵̵ˍʡɂǵͮʡ́˱՟͝ڂ̵́ʡ˱ͮڂ́ɿڂΞʡɟ΢ձڂƗʎʡ͝ڂʡ͝ڂȻɟɂǵͽ͝ɟڂͮʎɟڂ˪ǵʽɟͮ͝ʡɂڂ˪́˱́ˍʡͮʎ ǵ̵̵̿́ǵɂʎڂʡ͝ڂͮ͝ʡˍˍڂͮʎɟڂ˪́ͮ͝ڂ̵̵́ͽˍǵ̿ڂ΢ʡͮʎʡ˱ڂͮʎɟڂŴ Ŵڂǵ˱ɎڂĖǵ̿ǵΞɟˍڂɂ́˪˪ͽ˱ʡͮΰհ Ȼͽͮڂǵˍ́͝ڂȻɟɂǵͽ͝ɟڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂǵ˱ɎڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪͝ڂɂ́˪ɟڂ΢ʡͮʎڂǵ ΢ʎ́ˍɟڂ͝ɟͮڂ́ɿڂ̵̿́Ȼˍɟ˪͝ڂͮʎǵͮڂǵ̿ɟڂȻɟΰ́˱Ɏڂͮʎɟڂ͝ɂ̵́ɟڂ́ɿڂͮʎʡ͝ڂȻ́́˅ձ Ɨʎǵ˱˅͝ڂͮ́ڂʡͮ͝ڂʡ˱Ɏʡ̿ɟɂͮڂǵ˱ɎڂɎɟɂ́ͽ̵ˍɟɎڂɂʎǵ̿ǵɂͮɟ̿ʡͮ͝ʡɂ͝ڂͮʎ́ͽʄʎհڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂǵ˱ڂɟΫɂɟˍˍɟ˱ͮڂ΢ǵΰڂ́ɿڂ˪́Ɏɟˍˍʡ˱ʄڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ձڂƉ˅ʡ̵̵ʡ˱ʄڂͮʎɟ ̵ͮ́ʡɂڂǵˍͮ́ʄɟͮʎɟ̿ڂ΢́ͽˍɎڂ˪ɟǵ˱ڂ˪ʡ͝͝ʡ˱ʄڂ́ͽͮڂ́˱ڂɟΫ̵ɟ̿ʡɟ˱ɂʡ˱ʄڂͮʎɟڂͮ̿͝ɟ˱ʄͮʎڂ́ɿ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ΢ʡͮʎʡ˱ڂǵڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪հڂ́͝ڂ΢ɟڂ΢ʡˍˍڂ̵͝ɟ˱Ɏڂ́˱ɟڂɂʎǵ̵ͮɟ̿ Ɏʡ͝ɂͽ͝͝ʡ˱ʄڂ́͝˪ɟڂʎʡʄʎՈˍɟΞɟˍڂʡɎɟǵ͝ձ ǆʎǵͮڂ˪ǵ˅ɟ͝ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂǵ˱Ɏڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂ͝ͽɂʎڂǵڂʄ́́Ɏڂ˪ǵͮɂʎڂʡ͝ڂͮʎǵͮ Ȼ́ͮʎڂɿ́ɂͽ͝ڂ́˱ڂȻɟʡ˱ʄڂɎɟɂ́ͽ̵ˍɟɎڂǵ˱Ɏڂ͝ɂǵˍǵȻˍɟձڂڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟڂǵ̿ɂʎʡͮɟɂͮͽ̿ɟ ɂ́˱͝ʡͮ͝͝ڂ́ɿڂ͝ɟΞɟ̿ǵˍڂͮ͝ǵ˱Ɏǵˍ́˱ɟڂ͝ɟ̿Ξʡɂɟ͝հڂɟǵɂʎڂˍʡΞʡ˱ʄڂʡ˱ڂͮʎɟʡ̿ڂʡ́͝ˍǵͮɟɎ ȻͽȻȻˍɟհڂɂ́˪˪ͽ˱ʡɂǵͮʡ˱ʄڂ΢ʡͮʎڂɟǵɂʎڂ́ͮʎɟ̿ڂΞʡǵڂ˪ɟ͝͝ǵʄɟ͝ڂձ ƗƗŴڂʡ͝ڂǵڂɂ́˪˪́˱ ΢ǵΰڂ́ɿڂɎ́ʡ˱ʄڂ́͝ԳձڂƗʎɟ͝ɟڂ͝ɟ̿Ξʡɂɟ͝ڂǵ̿ɟڂ͝˪ǵˍˍڂǵ̵̵ˍʡɂǵͮʡ́˱͝ڂ΢ʡͮʎڂͮʎɟʡ̿ڂ́΢˱ ɎǵͮǵȻǵ͝ɟհڂͮʎɟʡ̿ڂ́΢˱ڂɂ́ɎɟڂԲ́ɿͮɟ˱ڂͽ͝ʡ˱ʄڂɎʡɿɿɟ̿ɟ˱ͮڂˍǵ˱ʄͽǵʄɟ͝ڂȻɟͮ΢ɟɟ˱ ͮʎɟ˪Գհڂǵ˱Ɏڂͮʎɟʡ̿ڂ́΢˱ڂʡ˱ͮɟ̿˱ǵˍڂͮ͝ǵͮɟձ żɟ̵ˍǵɂɟڂգ ƗƗŴڂ˪ɟ͝͝ǵʄɟ͝դڂ΢ʡͮʎڂգɟΞɟ˱ͮ͝դհڂǵ˱Ɏڂΰ́ͽڂͮ͝ǵ̿ͮڂͮ́ڂ͝ɟɟڂʎ́΢ڂȻ́ͮʎ ̵ǵ̿ǵɎʡʄ˪͝ڂ̵ɟ̿ɿɟɂͮˍΰڂɿʡͮڂͮ́ʄɟͮʎɟ̿ձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂ́ɿͮɟ˱ڂʎǵΞɟڂǵڂɂɟ˱ͮ̿ǵˍ ˪ɟ͝͝ǵʄɟڂȻͽ͝ڂͮʎǵͮڂͮʎɟΰڂͽ͝ɟڂͮ́ڂ͝ɟ˱Ɏڂ˪ɟ͝͝ǵʄɟ͝ڂͮ́հڂǵ˱Ɏڂ̿ɟɂɟʡΞɟ ˱́ͮʡɿʡɂǵͮʡ́˱͝ڂɿ̿́˪հڂɟǵɂʎڂ́ͮʎɟ̿ձڂ^Ϋǵɂͮˍΰڂʎ́΢ڂ΢ɟڂɎɟ͝ɂ̿ʡȻɟɎڂ́ͽ̿ڂɟΞɟ˱ͮڂȻͽ͝ձ


Ԇԏձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ԆԐԅ Ɖʡ˱ɂɟڂɂ́˪˪ͽ˱ʡɂǵͮʡ́˱ڂȻɟͮ΢ɟɟ˱ڂ͝ɟ̿Ξʡɂɟ͝ڂʎǵ̵̵ɟ˱͝ڂ́Ξɟ̿ڂͮʎɟڂ΢ʡ̿ɟڂԲͽ͝ʡ˱ʄ ƗƗŴڂ́̿ڂǵ˱ΰڂ́ͮʎɟ̿ڂ˅ʡ˱Ɏڂ́ɿڂ̵̿́ͮ́ɂ́ˍԳհڂ΢ɟ՟ˍˍڂ˱ɟɟɎڂ΢ǵΰ͝ڂͮ́ڂ͝ɟ̿ʡǵˍʡφɟ ˪ɟ͝͝ǵʄɟ͝հڂʽͽͮ͝ڂˍʡ˅ɟڂ΢ɟڂ˱ɟɟɎڂͮ́ڂ͝ɟ̿ʡǵˍʡφɟڂɟΞɟ˱ͮ͝ڂͮ́ڂͮ́̿͝ɟڂͮʎɟ˪ձ ͝ڂ΢ɟˍˍڂǵ͝ڂͮʎǵͮհڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ˱́ͮڂ́˱ˍΰڂ́ɿɿɟ̿͝ڂǵڂ΢ǵΰڂ́ɿڂʡ˱Ɏʡ̿ɟɂͮ ɂ́˪˪ͽ˱ʡɂǵͮʡ́˱հڂȻͽͮڂʡͮڂǵˍ́͝ڂ̵̿́ΞʡɎɟ͝ڂǵڂ΢ʎ́ˍɟڂ͝ɟͮڂ́ɿڂ̵ǵͮͮɟ̿˱͝ڂɿ́̿ڂɎɟǵˍʡ˱ʄ ΢ʡͮʎڂ˪ǵ˱ǵʄʡ˱ʄڂͮ͝ǵͮɟڂȻǵ͝ɟɎڂ́˱ڂ͝ͽɂʎڂɂ́˪˪ͽ˱ʡɂǵͮʡ́˱ձ Ǔ́ͽڂɂǵ˱ڂ͝ɟɟڂ΢ʎΰڂͮʎɟڂͮ΢́ڂǵ̿ɟڂ͝ͽɂʎڂǵڂʄ̿ɟǵͮڂ˪ǵͮɂʎձ Äͮ՟͝ڂ˱́ͮڂǵˍˍڂɿͽ˱ڂǵ˱Ɏڂʄǵ˪ɟ͝մڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂǵɎɎڂǵڂˍ́ͮڂ́ɿڂɂʎǵˍˍɟ˱ʄɟ͝ڂɿ́̿ ̵̿́ʄ̿ǵ˪˪ɟ̿͝ڂǵ˱ɎڂɎɟΞ̵́͝ڂͮ́ڂɎɟǵˍڂ΢ʡͮʎձڂÄ˱ڂɿǵɂͮհڂ˪ǵ˱ΰڂ΢ɟˍˍՈ˅˱́΢˱ڂ́͝ɿͮ΢ǵ̿ɟ ǵ̿ɂʎʡͮɟɂͮ͝ڂˍʡ˅ɟڂ^̿ʡɂڂ^Ξǵ˱͝ڂǵ˱Ɏڂ̿ɟʄڂǓ́ͽ˱ʄڂ΢ǵ̿˱ڂǵ˱Ɏڂͮǵˍ˅ڂǵȻ́ͽͮڂͮʎɟ ɂ́˪̵ˍɟΫʡͮΰڂ́ɿڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ձ Ėɟͮ՟͝ڂͮǵ˅ɟڂ́˱ɟڂɟΫǵ˪̵ˍɟڂͮ́ڂʡˍˍͽͮ̿͝ǵͮɟڂͮʎɟڂ˅ʡ˱Ɏڂ́ɿڂɂ́˪̵ˍɟΫʡͮΰڂΰ́ͽڂʎǵΞɟڂͮ́ Ɏɟǵˍڂ΢ʡͮʎձ ǆɟ՟ˍˍڂͽ͝ɟڂͮʎɟڂ̵̿́Ɏͽɂͮڂʡ˱Ξɟ˱ͮ́̿ΰڂ͝ΰͮ͝ɟ˪ڂ΢ɟ՟ΞɟڂȻɟɟ˱ڂͽ͝ʡ˱ʄڂʡ˱ڂͮʎɟڂɟΫǵ˪̵ˍɟ͝հ ǵ˱Ɏڂ΢ɟ՟ˍˍڂʡ˪ǵʄʡ˱ɟڂ΢ɟ՟̿ɟڂ˪ǵφ́˱ڂɿ́̿ڂǵڂ˪́˪ɟ˱ͮձڂÄͮ՟͝ڂʡ˪̵́͝͝ʡȻˍɟڂͮ́ڂʎǵΞɟڂ́˱ɟ ɂɟ˱ͮ̿ǵˍڂ̵ˍǵɂɟڂ͝ɟ̿Ξʡ˱ʄڂǵˍˍڂ˪ǵφ́˱՟͝ڂʄˍ́Ȼǵˍڂͮ̿ǵɿɿʡɂڂͮ́ڂ˪ǵ˱ǵʄɟڂʡ˱Ξɟ˱ͮ́̿ΰհڂ́͝ ΢ɟڂ˱ɟɟɎڂͮ́ڂ͝ɂǵˍɟڂʎ́̿ʡφ́˱ͮǵˍˍΰڂǵɂ̿́͝͝ڂͮʎɟڂʄˍ́Ȼɟձ ǆʎǵͮڂʎǵ̵̵ɟ˱͝ڂ΢ʎɟ˱ڂǵڂͽ͝ɟ̿ڂǵɎɎ͝ڂǵ˱ڂʡͮɟ˪ڂͮ́ڂǵڂɂǵ̿ͮڂ́̿ڂɂʎɟɂ˅͝ڂʡͮڂ́ͽͮհڂǵ˱Ɏ ͮʎɟڂ̵̿́Ɏͽɂͮڂʡ˱Ξɟ˱ͮ́̿ΰڂ˪ͽͮ͝ڂȻɟڂͽ̵ɎǵͮɟɎԬڂƗʎɟڂʡ˱Ξɟ˱ͮ́̿ΰڂ͝ɟ̿Ξʡɂɟڂɂˍ́͝ɟͮ͝ڂȻΰ ΢ʡˍˍڂʎǵ˱Ɏˍɟڂͮʎǵͮڂ̿ɟ̻ͽɟͮ͝հڂȻͽͮڂʡͮڂǵˍ́͝ڂ˱ɟɟɎ͝ڂͮ́ڂȻɟڂ˅ɟ̵ͮڂʡ˱ڂ͝ΰ˱ɂڂ΢ʡͮʎڂ́ͮʎɟ̿ ͝ɟ̿Ξʡɂɟ͝ձڂżɟ˪ɟ˪Ȼɟ̿մڂɟǵɂʎڂ˱́Ɏɟڂʎǵ͝ڂʡͮ͝ڂ́΢˱ڂɎǵͮǵȻǵ͝ɟڂͮ́ڂɟ˱͝ͽ̿ɟڂͮʎɟ̿ɟ՟͝ ˱́ڂȻ́ͮͮˍɟ˱ɟɂ˅ձڂĩ́΢ڂʡ˪ǵʄʡ˱ɟڂǵ˱́ͮʎɟ̿ڂɂͽͮ́͝˪ɟ̿ڂǵɎɎʡ˱ʄڂͮʎɟڂ͝ǵ˪ɟڂʡͮɟ˪ڂǵͮ ɟΫǵɂͮˍΰڂͮʎɟڂ͝ǵ˪ɟڂ̵́ʡ˱ͮڂʡ˱ڂͮʡ˪ɟڂȻͽͮڂ́˱ڂǵ˱́ͮʎɟ̿ڂ˱́ɎɟձڂÄ˱ڂ̿ɟǵˍʡͮΰհڂͮʎɟڂʡͮɟ˪ ΢ǵ͝ڂǵˍ̿ɟǵɎΰڂ́͝ˍɎڂǵ˱Ɏڂ́ͽͮڂ́ɿڂͮ́͝ɂ˅ڂȻɟɂǵͽ͝ɟڂ́ɿڂͮʎɟڂ̵ͽ̿ɂʎǵ͝ɟڂ́˱ڂ˱́Ɏɟڂհ Ȼͽͮڂ˱́Ɏɟڂ@ڂ΢ǵ͝˱՟ͮڂǵ΢ǵ̿ɟڂ́ɿڂͮʎ́͝ɟڂɂʎǵ˱ʄɟ͝ڂΰɟͮձ


Ԇԏձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ԆԐԆ ́΢ڂ΢ʡˍˍڂΰ́ͽڂɎɟǵˍڂ΢ʡͮʎڂ͝ͽɂʎڂɂ́˱ɿˍʡɂͮ͝ԬڂƗʎʡ͝ڂ̵̿́Ȼˍɟ˪ڂʡ͝ڂɂǵˍˍɟɎڂͮʎɟڂ̵̿́Ȼˍɟ˪ ́ɿڂɟΞɟ˱ͮͽǵˍڂɂ́˱͝ʡͮ͝ɟ˱ɂΰմڂʡɿڂ΢ɟڂɎɟɂʡɎɟڂͮ́ڂ͝ɂǵˍɟڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂʎ́̿ʡφ́˱ͮǵˍˍΰڂͮ́ ʡ˪̵̿́ΞɟڂǵΞǵʡˍǵȻʡˍʡͮΰհڂʡͮڂ˪ɟǵ˱͝ڂ΢ɟ՟̿ɟڂ̵ǵΰʡ˱ʄڂͮʎɟڂ̵̿ʡɂɟڂ΢ʡͮʎڂɂ́˱͝ʡͮ͝ɟ˱ɂΰձ ġǵ˅ʡ˱ʄڂ͝ͽ̿ɟڂɟΞɟ̿ΰͮʎʡ˱ʄڂʡ͝ڂɂ́˱͝ʡͮ͝ɟ˱ͮڂǵͮڂǵˍˍڂͮʡ˪ɟ͝ڂ΢́ͽˍɎڂ˪ɟǵ˱ڂʡ˱ͮ̿́Ɏͽɂʡ˱ʄ ǵڂɂɟ˱ͮ̿ǵˍڂ͝ɟ̿Ξʡɂɟڂ˪ǵ˱ǵʄʡ˱ʄڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎհڂǵ˱Ɏڂͮʎͽ͝ڂɂ̿ɟǵͮʡ˱ʄڂǵ ˱ɟ΢ڂȻ́ͮͮˍɟ˱ɟɂ˅ձ Ǔ́ͽڂɟʡͮʎɟ̿ڂɂʎ́́͝ɟڂȻɟͮ΢ɟɟ˱ڂǵΞǵʡˍǵȻʡˍʡͮΰڂ́̿ڂɂ́˱͝ʡͮ͝ɟ˱ɂΰڂՈڂΰ́ͽڂɂǵ˱՟ͮڂʎǵΞɟ Ȼ́ͮʎձ ̿ɟʄڂǓ́ͽ˱ʄڂɎɟ͝ɂ̿ʡȻɟ͝ڂǵڂʄ̿ɟǵͮڂ΢ǵΰڂ́ɿڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂͮʎʡ͝ڂ̵̿́Ȼˍɟ˪մڂʎɟڂ͝ǵΰ͝ ͮ́ڂɟ˪Ȼ̿ǵɂɟڂʡͮڂǵ˱ɎڂɎɟǵˍڂ΢ʡͮʎڂͮʎɟڂɂ́˱͝ɟ̻ͽɟ˱ɂɟ͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂɿʡʄʎͮʡ˱ʄڂʡͮձ Ėɟͮ՟͝ڂˍ́́˅ڂǵͮڂͮʎɟڂ̿ɟǵˍڂ΢́̿ˍɎڂɿ́̿ڂǵڂ˪́˪ɟ˱ͮձڂÄ˪ǵʄʡ˱ɟڂͮʎɟ̿ɟڂǵ̿ɟڂͮ΢́ڂ̵ʎΰ͝ʡɂǵˍ ͝ʎ̵́͝ڂͽ͝ʡ˱ʄڂǵڂ͝ʎǵ̿ɟɎڂ΢ǵ̿ɟʎ́ͽ͝ɟհڂǵ˱Ɏڂͮ΢́ڂɂͽͮ́͝˪ɟ̿͝ڂ́̿Ɏɟ̿ڂͮʎɟڂ͝ǵ˪ɟ ̵̿́ɎͽɂͮڂǵͮڂɟΫǵɂͮˍΰڂͮʎɟڂ͝ǵ˪ɟڂͮʡ˪ɟձڂ ́΢ڂ΢́ͽˍɎڂ͝ͽɂʎڂǵڂ̵̿́Ȼˍɟ˪ڂȻɟ ̿ɟ́͝ˍΞɟɎԬڂľ˱ɂɟڂͮʎɟڂ̵̿́Ȼˍɟ˪ڂʡ͝ڂɎɟͮɟɂͮɟɎڂȻΰڂɟʡͮʎɟ̿ڂͮ́̿͝ɟڂ˪ǵ˱ǵʄɟ̿ڂڂ́̿ ͮ́̿͝ɟڂ˪ǵ˱ǵʄɟ̿ڂ@հڂ́˱ɟڂɂͽͮ́͝˪ɟ̿՟͝ڂ́̿Ɏɟ̿ڂʡ͝ڂɂǵ˱ɂɟˍˍɟɎڂ́̿ڂɎɟˍǵΰɟɎڂǵɿͮɟ̿ڂͮʎɟ ɿǵɂͮձ ̿ɟʄڂǓ́ͽ˱ʄڂ͝ǵΰ͝ڂͮʎǵͮڂͮʎɟڂ˅ɟΰڂʡ˱ڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂɟΞɟ˱ͮͽǵˍڂɂ́˱͝ʡͮ͝ɟ˱ɂΰڂʡ͝˱՟ͮڂͮ́ ̵̿ɟΞɟ˱ͮڂʡͮհڂȻͽͮڂͮ́ڂȻɟڂǵȻˍɟڂͮ́ڂɎɟͮɟɂͮڂʡͮڂʡ˱ڂͮʡ˪ɟհڂǵ˱Ɏڂͮ́ڂɎɟǵˍڂ΢ʡͮʎڂʡͮڂ΢ʎɟ˱ڂʡͮ ́ɂɂͽ̿͝հڂʽͽͮ͝ڂˍʡ˅ɟڂ΢ɟ՟ɎڂɎ́ڂʡ˱ڂ̿ɟǵˍڂˍʡɿɟձ ǆʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂ΢ɟڂʎǵΞɟڂǵڂ́͝ˍͽͮʡ́˱ڂǵͮڂʎǵ˱ɎմڂɎɟͮɟɂͮڂǵɿͮɟ̿ڂͮʎɟڂɿǵɂͮ ΢ʎɟͮʎɟ̿ڂͮ΢́ڂɂ́˱ɿˍʡɂͮʡ˱ʄڂɟΞɟ˱ͮ͝ڂ́ɂɂͽ̿̿ɟɎհڂǵ˱ɎڂʎǵΞɟڂǵڂ͝ɟ̵ǵ̿ǵͮɟڂɿˍ́΢ڂʡ˱ ̵ˍǵɂɟڂɿ́̿ڂ΢ʎɟ˱ڂͮʎǵͮڂʎǵ̵̵ɟ˱͝ձڂÄɿڂǵڂɂ́˱ɿˍʡɂͮڂʎǵ̵̵ɟ˱͝ڂ́˱ɂɟڂǵڂ˪́˱ͮʎհڂʡͮ՟͝ ̵̿́ȻǵȻˍΰڂ˱́ͮڂ΢́̿ͮʎڂȻͽʡˍɎʡ˱ʄڂǵ˱ڂǵͽͮ́˪ǵͮɟɎڂɿˍ́΢ڂͮ́ڂʎǵ˱ɎˍɟڂʡͮձڂÄɿհڂ́˱ڂͮʎɟ ́ͮʎɟ̿ڂʎǵ˱Ɏհڂʡͮڂʎǵ̵̵ɟ˱͝ڂԋԅڂͮʡ˪ɟ͝ڂɟΞɟ̿ΰڂ͝ɟɂ́˱Ɏհڂʡͮ՟͝ڂɂ̿ͽɂʡǵˍڂͮ́ڂʎǵ˱Ɏˍɟڂʡͮ ǵͽͮ́˪ǵͮʡɂǵˍˍΰձڂƗʎɟڂʄ̿ɟǵͮڂ̵ǵ̿ͮڂʡ͝հڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʄʡΞɟ͝ڂͽ͝ڂǵˍˍڂͮʎɟڂȻͽʡˍɎʡ˱ʄ Ȼˍ́ɂ˅͝ڂ΢ɟڂ˱ɟɟɎڂͮ́ڂȻɟڂǵȻˍɟڂͮ́ڂɎɟͮɟɂͮڂ͝ͽɂʎڂɂ́˱ɿˍʡɂͮ͝հڂǵ˱Ɏڂͮ́ڂʎǵ˱Ɏˍɟڂͮʎɟ˪ ǵɂɂ́̿Ɏʡ˱ʄˍΰձ


Ԇԏձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ԆԐԇ Ėɟͮ՟͝ڂɂ́˱ͮʡ˱ͽɟڂ΢ʡͮʎڂ́ͽ̿ڂɟΫǵ˪̵ˍɟձڂƗʎɟ̿ɟڂǵ̿ɟڂͮ΢́ڂʡ˱Ξɟ˱ͮ́̿ΰڂ˱́Ɏɟ͝հڂɟǵɂʎ ΢ʡͮʎڂͮʎɟʡ̿ڂ́΢˱ڂɂ̵́ΰڂ́ɿڂͮʎɟڂ̵̿́Ɏͽɂͮڂʡ˱Ξɟ˱ͮ́̿ΰձڂǆʎɟ˱ڂǵ˱ڂ ڂɟΞɟ˱ͮ ɂ́˪ɟ͝ڂʡ˱ͮ́ڂ˱́Ɏɟڂհڂʡͮڂ΢ʡˍˍڂȻɟڂͮ́̿͝ɟɎհڂǵ˱Ɏڂͮʎɟڂɂͽͮ́͝˪ɟ̿ڂ΢ʡˍˍڂȻɟڂͮ́ˍɎ ɟΞɟ̿ΰͮʎʡ˱ʄڂʡ͝ڂľČձڂͮڂͮʎɟڂ͝ǵ˪ɟڂͮʡ˪ɟհڂǵ˱ڂ ڂɟΞɟ˱ͮڂɿ́̿ڂͮʎɟڂ́ͮʎɟ̿ ɂͽͮ́͝˪ɟ̿ڂ΢ʡͮʎڂͮʎɟڂ͝ǵ˪ɟڂ̵̿́Ɏͽɂͮڂǵ̿̿ʡΞɟ͝ڂǵͮڂ˱́Ɏɟڂ@հڂ΢ʎʡɂʎڂɎ́ɟ͝˱՟ͮڂ˅˱́΢ ΰɟͮڂǵȻ́ͽͮڂͮʎɟڂɂʎǵ˱ʄɟ͝ڂͮʎǵͮڂʎǵ̵̵ɟ˱ɟɎڂʡ˱ڂ˱́Ɏɟڂձ


Ԇԏձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ԆԐԉ ĩ́΢հڂɟǵɂʎڂ̿ɟɂ́̿ɎɟɎڂɟΞɟ˱ͮڂʡ͝ڂʄʡΞɟ˱ڂǵڂ͝ɟ̻ͽɟ˱ɂɟڂ˱ͽ˪Ȼɟ̿մڂԆհڂԇհڂԉհڂԊհڂղ ǆʎɟ˱ɟΞɟ̿ڂǵ˱ڂɟΞɟ˱ͮڂʡ͝ڂ̿ɟɂ́̿ɎɟɎڂȻΰڂǵڂ˱́Ɏɟհڂͮʎʡ͝ڂ͝ɟ̻ͽɟ˱ɂɟڂ˱ͽ˪Ȼɟ̿ ʡ˱ɂ̿ɟǵ͝ɟ͝ڂȻΰڂ́˱ɟձ


Ԇԏձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ԆԐԊ @́ͮʎڂ˱́Ɏɟ͝ڂ͝ΰ˱ɂڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂͮʎɟʡ̿ڂ͝ɟ̻ͽɟ˱ɂɟڂ˱ͽ˪Ȼɟ̿͝ڂȻɟͮ΢ɟɟ˱ڂɟǵɂʎ ́ͮʎɟ̿հڂȻͽͮڂ˱́ͮڂɟΫǵɂͮˍΰڂǵͮڂͮʎɟڂͮʡ˪ɟڂͮʎɟڂɂͽͮ́͝˪ɟ̿ڂǵɎɎ͝ڂͮʎɟʡ̿ڂʡͮɟ˪ձڂɎɎʡ˱ʄ ʡͮɟ˪͝ڂ͝ʎ́ͽˍɎڂȻɟڂǵڂ̻ͽʡɂ˅ڂǵɂͮʡ́˱հڂ͝ΰ˱ɂʡ˱ʄڂɟΞɟ˱ͮ͝ڂɂǵ˱ڂȻɟڂʎǵ˱ɎˍɟɎڂǵ͝ڂǵ Ȼǵɂ˅ʄ̿́ͽ˱Ɏڂͮǵ͝˅ձڂǆʎɟ˱ڂͮʎɟ͝ɟڂͮ΢́ڂ˱́Ɏɟ͝ڂ͝ΰ˱ɂڂͮʎɟʡ̿ڂɟΞɟ˱ͮ͝ڂͮʎ́ͽʄʎհڂͮʎɟΰ՟ˍˍ ˱́ͮʡɂɟڂǵڂɂ́˱ɿˍʡɂͮڂʡ˱ڂ͝ɟ̻ͽɟ˱ɂʡ˱ʄմڂͮʎɟ̿ɟڂ΢ɟ̿ɟڂͮ΢́ڂɟΞɟ˱ͮ͝հڂ́˱ڂ͝ɟ̵ǵ̿ǵͮɟ ˱́Ɏɟ͝հڂͮʎǵͮڂɎʡɎ˱՟ͮڂ˅˱́΢ڂǵȻ́ͽͮڂͮʎɟڂɿͽˍˍڂͮ͝ǵͮɟڂ́ɿڂͮʎɟڂ́ͮʎɟ̿ڂ˱́Ɏɟڂ΢ʎɟ˱ڂͮʎɟΰ ΢ɟ̿ɟڂ̿ɟɂ́̿ɎɟɎձڂƗʎʡ͝ڂ˪ɟǵ˱͝ڂͮʎɟ̿ɟ՟͝ڂǵڂ̵́ͮɟ˱ͮʡǵˍڂ̵̿́Ȼˍɟ˪ձ


Ԇԏձڂġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ ԆԐԋ Äɿڂͮʎɟ̿ɟ՟͝ڂɟ˱́ͽʄʎڂͮ́͝ɂ˅ڂǵΞǵʡˍǵȻˍɟڂͮ́ڂʎǵ˱ɎˍɟڂȻ́ͮʎڂɟΞɟ˱ͮ͝հڂͮʎɟ˱ڂ˱́ͮʎʡ˱ʄ ʎǵ̵̵ɟ˱͝ձڂƗʎɟڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂ͝ΰ˱ɂɟɎڂȻɟͮ΢ɟɟ˱ڂͮʎɟڂ˱́Ɏɟ͝ڂǵ˱Ɏڂǵˍˍڂʡ͝ڂɿʡ˱ɟձڂÄɿհ ʎ́΢ɟΞɟ̿հڂͮʎɟ̿ɟڂʡ͝ڂǵڂ˪ʡ͝˪ǵͮɂʎڂͮʎǵͮڂ̿ɟ͝ͽˍͮ͝ڂʡ˱ڂǵڂ˱ɟʄǵͮʡΞɟڂǵ˪́ͽ˱ͮڂ́ɿڂͮ́͝ɂ˅հ ΢ɟڂ̵̿́ȻǵȻˍΰڂ͝ʎ́ͽˍɎڂɎ́ڂ́͝˪ɟͮʎʡ˱ʄձڂǆɟڂɎʡ̵͝ǵͮɂʎڂǵڂ˱ɟ΢ڂɟΞɟ˱ͮڂͮ́ڂʡ˱Ɏʡɂǵͮɟ ͮʎǵͮڂǵڂɂ́˱ɿˍʡɂͮڂʎǵ̵̵ɟ˱ɟɎհڂǵ˱ɎڂʎǵΞɟڂǵڂ͝ɟ̵ǵ̿ǵͮɟڂʎǵ˱Ɏˍɟ̿ڂɿ́̿ڂʡͮձڂƗʎʡ͝ڂɟΞɟ˱ͮ ɂ́ͽˍɎڂȻɟڂɂǵˍˍɟɎڂ հڂɿ́̿ڂɟΫǵ˪̵ˍɟձ Ɨʎɟ̿ɟڂ΢́ͽˍɎڂȻɟڂǵڂ̿ɟǵɂͮ́̿ڂˍʡͮ͝ɟ˱ʡ˱ʄڂɿ́̿ڂͮʎʡ͝ڂɟΞɟ˱ͮհڂǵ˱Ɏڂʡͮڂ΢́ͽˍɎڂ˅˱́΢ڂʎ́΢ ͮ́ڂʎǵ˱Ɏˍɟڂ͝ͽɂʎڂǵڂɂ́˱ɿˍʡɂͮձڂġǵΰȻɟڂ́˱ɟڂͽ͝ɟ̿ڂ͝ʎ́ͽˍɎڂ̿ɟɂɟʡΞɟڂǵڂɂǵ˱ɂɟˍˍǵͮʡ́˱ ˪ǵʡˍհڂǵ˱Ɏڂ˪ǵΰȻɟڂ́˱ɟڂ́̿Ɏɟ̿ڂ͝ʎ́ͽˍɎڂȻɟڂ̵̵́ͮ́͝˱ɟɎնڂʡͮڂǵˍˍڂɎɟ̵ɟ˱Ɏ͝ڂ́˱ڂ΢ʎǵͮ ͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ڂɟΫ̵ɟɂͮ͝ձ Ǔ́ͽڂɂǵ˱ڂʡ˪ǵʄʡ˱ɟڂͮʎɟڂɂ́˪̵ˍɟΫʡͮΰڂ́ɿڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎڂͮʎɟ͝ɟڂ˅ʡ˱Ɏ͝ڂ́ɿڂ̵̿́Ȼˍɟ˪͝ ʡ˱ڂ̿ɟǵˍՈˍʡɿɟڂǵ̵̵ˍʡɂǵͮʡ́˱͝ձڂĖͽɂ˅ʡˍΰڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝ڂǵڂʄ̿ɟǵͮڂͮ́́ˍڂͮ́ڂʎɟˍ̵ ͝ͽ̵̵́̿ͮڂΰ́ͽڂʡ˱ڂʎǵ˱Ɏˍʡ˱ʄڂͮʎɟ˪ձڂÄɿڂΰ́ͽ՟̿ɟڂʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ڂ̿ɟǵɎʡ˱ʄڂ˪́̿ɟڂǵȻ́ͽͮ ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝հڂÄڂɂǵ˱ڂ̿ɟɂ́˪˪ɟ˱Ɏڂġǵͮͮʎʡǵ͝ڂĩ́Ȼǵɂ˅՟͝ڂȻ́́˅ڂɂǵˍˍɟɎ գġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂɿ́̿ڂ^Ξɟ̿ΰ́˱ɟդձڂǆɟ՟ˍˍڂˍɟǵΞɟڂʡͮڂǵͮڂͮʎʡ͝ڂͮʎ́ͽʄʎհڂ͝ʡ˱ɂɟڂ́ͮʎɟ̿ ˪ʡɂ̿́͝ɟ̿Ξʡɂɟڂ̵ͮ́ʡɂ͝ڂǵ̿ɟڂ́ͽͮ͝ʡɎɟڂͮʎɟڂ͝ɂ̵́ɟڂ́ɿڂͮʎʡ͝ڂȻ́́˅ձ


ԆԐձڂŴǵ̿ͮʡǵˍڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄ ԆԐԍ Ɨʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅հڂ΢ɟ՟Ξɟڂǵˍ΢ǵΰ͝ڂ˪ǵɎɟڂͮʎɟڂǵ͝͝ͽ˪̵ͮʡ́˱ڂͮʎǵͮڂ́ͽ̿ڂ΢ʎ́ˍɟ ͝ΰͮ͝ɟ˪ڂʡ͝ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎհڂǵ˱Ɏڂ΢ɟ՟Ξɟڂ˱ɟΞɟ̿ڂɂ́˱͝ʡɎɟ̿ɟɎڂ́ͮʎɟ̿΢ʡ͝ɟڂȻɟɂǵͽ͝ɟ ͮʎʡ͝ڂȻ́́˅ڂʡ͝ڂǵȻ́ͽͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄհڂǵɿͮɟ̿ڂǵˍˍձڂĩɟΞɟ̿ͮʎɟˍɟ͝͝հڂʡͮ՟͝ڂǵ˱ڂʡ˪̵́̿ͮǵ˱ͮ ʡ͝͝ͽɟڂͮ́ڂǵɎɎ̿ɟ͝͝մڂʡ͝ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂΰ́ͽ̿ڂ΢ʎ́ˍɟڂ̵̿́ʽɟɂͮڂǵڂʄ́́ɎڂʡɎɟǵԬڂǆʎǵͮ ǵ̿ɟڂͮʎɟڂǵˍͮɟ̿˱ǵͮʡΞɟ͝Ԭ Ėɟͮ՟͝ڂ̿ɟΞʡ͝ʡͮڂ́ͽ̿ڂɟΞɟ˱ͮڂɿˍ́΢ڂɎʡǵʄ̿ǵ˪ڂǵ˱ɎڂǵɎɎڂǵڂɿɟ΢ڂ˪́̿ɟڂͮ͝ʡɂ˅ΰڂ˱́ͮɟ͝ڂͮ́ ˱ǵ˪ɟڂ́ͽ̿ڂǵʄʄ̿ɟʄǵͮɟ͝մ





Orderconpteted Reoctor ‘creatededer createorser Par Sendorder att


ԆԐձڂŴǵ̿ͮʡǵˍڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄ ԆԐԐ ĩ́ͮɟڂͮʎǵͮڂÄڂ̿ɟ˪́ΞɟɎڂͮʎɟڂǵ̿̿́΢͝ڂȻɟͮ΢ɟɟ˱ڂɟΞɟ˱ͮ͝ڂǵ˱Ɏڂ̿ɟǵɂͮ́̿͝ڂɿ́̿ڂ˱́΢ Ȼɟɂǵͽ͝ɟڂͮʎɟΰڂǵɎɎڂ˪́̿ɟڂ˱́ʡ͝ɟڂǵ˱Ɏڂǵ̿ɟ˱՟ͮڂʡ˪̵́̿ͮǵ˱ͮڂʡ˱ڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿ձ ǵΞɟڂΰ́ͽڂɂ́˱͝ʡɎɟ̿ɟɎڂ΢ʎǵͮ՟͝ڂ˪ʡ͝͝ʡ˱ʄڂɿ̿́˪ڂͮʎʡ͝ڂɎʡǵʄ̿ǵ˪ԬڂƗʎɟ̿ɟ՟͝ڂǵͮڂˍɟǵͮ͝ ́˱ɟڂʡ˪̵́̿ͮǵ˱ͮڂͮʎʡ˱ʄڂÄڂɂǵ˱ڂͮʎʡ˱˅ڂǵȻ́ͽͮմڂǵڂ ڂǵʄʄ̿ɟʄǵͮɟձڂƉʎ́ͽˍɎڂͮʎǵͮ ǵʄʄ̿ɟʄǵͮɟڂͽ͝ɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂǵ͝ڂ΢ɟˍˍԬ Ɨʎɟڂǵ˱͝΢ɟ̿ڂͮ́ڂͮʎǵͮڂ̻ͽɟͮ͝ʡ́˱ڂ΢ʡˍˍڂɎɟ̵ɟ˱Ɏڂ́˱ڂͮʎɟڂ͝ɂ̵́ɟڂ́ɿڂΰ́ͽ̿ڂ̵̿́ʽɟɂͮڂǵ˱Ɏ ʡͮ͝ڂ̿ɟ̻ͽʡ̿ɟ˪ɟ˱ͮ͝ձڂÄڂ΢ǵ͝ڂ΢́̿˅ʡ˱ʄڂ́˱ڂǵڂ̵̿́ʽɟɂͮڂ́˱ɂɟڂ΢ʎɟ̿ɟڂͮʎɟڂɂˍʡɟ˱ͮڂɎʡɎ˱՟ͮ ˱ɟɟɎڂǵˍˍڂͮʎɟڂȻɟ˱ɟɿʡͮ͝ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʄǵΞɟڂ΢ʎɟ˱ڂʡͮڂɂǵ˪ɟڂͮ́ڂ̵̿́Ɏͽɂͮ͝ձ Č˱́΢ʡ˱ʄڂͮʎɟ̿ɟ՟͝ڂǵڂ͝ʡʄ˱ʡɿʡɂǵ˱ͮڂ́Ξɟ̿ʎɟǵɎڂͮ́ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ΢ʎɟ˱ڂʡͮ՟͝ڂ˱́ͮ ǵɂͮͽǵˍˍΰڂ˱ɟɂɟ͝͝ǵ̿ΰհڂ΢ɟڂɂǵ̿ɟɿͽˍˍΰڂɂ́˱͝ʡɎɟ̿ɟɎڂǵˍͮɟ̿˱ǵͮʡΞɟ͝ձ ÄɎɟǵˍˍΰհڂ΢ɟ՟Ɏڂ΢ǵ˱ͮڂ́˱ˍΰڂ̵ǵ̿ͮڂ́ɿڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂͮ́ڂȻɟڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎհڂǵ˱Ɏڂͮʎɟ ́ͮʎɟ̿ڂ̵ǵ̿ͮڂͮ́ڂȻɟڂǵڂ͝ʡ˪̵ˍɟڂHżƣSձ


ԆԐձڂŴǵ̿ͮʡǵˍڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄ ԇԅԅ Ɨʎǵͮڂ̵́͝ɟ͝ڂǵ˱ڂʡ͝͝ͽɟմ Äɿڂ̵̿́Ɏͽɂͮ͝ڂ΢ɟ̿ɟ˱՟ͮڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎհڂȻͽͮڂͮʎɟڂʡ˱Ξɟ˱ͮ́̿ΰڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮڂǵ˱Ɏ ͮʎɟڂ͝ʎ̵̵́ʡ˱ʄڂɂǵ̿ͮڂǵ̿ɟհڂ΢ʎǵͮڂ΢́ͽˍɎڂ̿ɟ̵ˍǵΰ͝ڂ́ɿڂ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂˍ́́˅ڂˍʡ˅ɟԬڂǆʎǵͮ ʎǵ̵̵ɟ˱͝ڂʡɿڂ΢ɟڂͮʎ̿́΢ڂǵ΢ǵΰڂǵˍˍڂɂǵ̿ͮՈ̿ɟˍǵͮɟɎڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ˱Ɏڂ΢ǵ˱ͮڂͮ́ڂ̿ɟȻͽʡˍɎ ͮʎɟ˪հڂȻͽͮڂͮʎɟ̿ɟ՟͝ڂǵڂɂǵ̿ͮڂʡͮɟ˪ڂ̿ɟɿɟ̿̿ʡ˱ʄڂͮ́ڂǵ˱ڂ́ˍɎڂ̵̿́Ɏͽɂͮڂͮʎǵͮڂʎǵ͝ڂ͝ʡ˱ɂɟ Ȼɟɟ˱ڂɎɟˍɟͮɟɎԬڂ ́΢ڂ΢́ͽˍɎڂ΢ɟڂ̿ɟɿɟ̿ڂȻǵɂ˅ڂͮ́ڂɎǵͮǵڂͮʎǵͮڂɎ́ɟ͝˱՟ͮڂɟΫʡͮ͝ ǵ˱ΰ˪́̿ɟڂʡ˱ڂͮʎɟڂHżƣSڂ̵ǵ̿ͮڂ́ɿڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱Ԭ Ɨʎɟڂ́͝ˍͽͮʡ́˱ڂʡ͝ڂǵɂͮͽǵˍˍΰڂ̿ʡʄʎͮڂȻɟɿ́̿ɟڂͽ͝նڂʡͮ՟͝ڂͮʎɟڂ́˱ɟڂ̿ͽˍɟڂ΢ɟ՟ΞɟڂȻɟɟ˱ ̿ɟ̵ɟǵͮʡ˱ʄڂ́Ξɟ̿ڂǵ˱Ɏڂ́Ξɟ̿ڂǵʄǵʡ˱մڂɟΞɟ˱ͮ͝ڂǵ̿ɟڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎձ Äɿڂ΢ɟڂ΢ǵ˱ͮڂͮ́ڂͽ͝ɟڂɎǵͮǵڂɿ̿́˪ڂǵڂ˱́˱ՈɟΞɟ˱ͮڂ́͝ͽ̿ɂɟɎڂ̵ǵ̿ͮڂ́ɿڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱հ ΢ɟڂɂǵ˱՟ͮڂͮ̿ͽͮ͝ڂͮʎǵͮڂɎǵͮǵڂͮ́ڂɟΫʡͮ͝ڂɿ́̿ɟΞɟ̿ձڂƉ́ڂ΢ɟڂɂ̵́ΰڂɎǵͮǵڂɿ̿́˪ڂ́ͽ̿ڂHżƣS ͝ΰͮ͝ɟ˪ڂͮ́ڂ́ͽ̿ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪ڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮ͝ձڂͮڂɿʡ̿ͮ͝ڂʎǵ˱Ɏհڂͮʎʡ͝ ˪ʡʄʎͮڂ͝ɟɟ˪ڂˍʡ˅ɟڂǵڂˍ́ͮڂ́ɿڂɎǵͮǵڂɎͽ̵ˍʡɂǵͮʡ́˱մڂͮʎɟڂ ڂɟΞɟ˱ͮڂ˱́΢ ˱́ͮڂ́˱ˍΰڂɂ́˱ͮǵʡ˱͝ڂǵڂ̿ɟɿɟ̿ɟ˱ɂɟڂͮ́ڂͮʎɟڂ̵̿́ɎͽɂͮհڂȻͽͮڂǵˍ́͝ڂʡͮ͝ڂ˱ǵ˪ɟհڂ̵̿ʡɂɟհ Ɏɟ͝ɂ̿ʡ̵ͮʡ́˱ڂǵ˱ɎڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮڂ˪ʡʄʎͮڂȻɟڂ̿ɟˍɟΞǵ˱ͮڂʡɿڂǵڂ̵̿́Ɏͽɂͮڂ΢ɟ̿ɟڂͮ́ڂȻɟ ̿ɟ˪́ΞɟɎڂʡ˱ڂͮʎɟڂɿͽͮͽ̿ɟձڂĖɟͮ՟͝ڂɂ́˱͝ʡɎɟ̿ڂ΢ʎǵͮڂ΢ɟڂʄɟͮڂʡ˱ڂ̿ɟͮͽ̿˱ڂͮʎ́ͽʄʎմ ΢ɟڂɂǵ˱ڂͽ͝ɟڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ́˱ˍΰڂʡ˱ڂ̵ǵ̿ͮ͝ڂ́ɿڂ́ͽ̿ڂǵ̵̵ˍʡɂǵͮʡ́˱ڂ΢ʎɟ̿ɟڂʡͮ ˪ǵ˅ɟ͝ڂ͝ɟ˱͝ɟն ́ͮʎɟ̿ڂ̵ǵ̿ͮ͝ڂ΢ʎɟ̿ɟڂHżƣSڂʡ͝ڂ͝ͽɿɿʡɂʡɟ˱ͮڂɎ́˱՟ͮڂ˱ɟɟɎڂǵ˱ΰڂ́Ξɟ̿ʎɟǵɎڂͮʎǵͮ ɂ́˪ɟ͝ڂ΢ʡͮʎڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄն Ȼ́ͮʎڂɂǵ˱ڂȻɟڂɂ́˪Ȼʡ˱ɟɎڂʡ˱ڂǵڂ΢ǵΰڂͮʎǵͮڂɟ˱͝ͽ̿ɟ͝ڂ́ͽ̿ڂɂ́Ɏɟڂ΢ʡˍˍڂ˅ɟɟ̵ ΢́̿˅ʡ˱ʄհڂɟΞɟ˱ڂ΢ʎɟ˱ڂ΢ɟڂ̿ɟȻͽʡˍɎڂͮʎɟڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ̵ǵ̿ͮձ Վ Վ Վ


ԆԐձڂŴǵ̿ͮʡǵˍڂ^Ξɟ˱ͮڂƉ́ͽ̿ɂʡ˱ʄ ԇԅԆ Ɨǵ˅ɟڂǵڂˍ́́˅ڂǵͮڂͮʎʡ͝ڂɎʡǵʄ̿ǵ˪մ ġǵΰȻɟڂΰ́ͽ՟Ξɟڂǵˍ̿ɟǵɎΰڂ˱́ͮʡɂɟɎڂͮʎɟڂ̵ǵ̿ǵˍˍɟˍ͝հڂȻͽͮڂ΢ɟ՟Ξɟڂɟ͝͝ɟ˱ͮʡǵˍˍΰڂǵ̵̵ˍʡɟɎ ǵڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟڂ˪ʡ˱Ɏ͝ɟͮڂͮ́ڂ΢ʎǵͮ՟͝ڂǵɂͮͽǵˍˍΰڂǵڂ˪́˱́ˍʡͮʎʡɂڂ͝ΰͮ͝ɟ˪ձڂǆɟڂɂǵ˱ ͝ɟɟڂǵڂɂˍɟǵ̿ڂȻ́ͽ˱Ɏǵ̿ΰڂȻɟͮ΢ɟɟ˱ڂͮʎɟڂHżƣSڂǵ˱ɎڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ̵ǵ̿ͮհڂǵ˱Ɏڂͮʎɟ ́˱ˍΰڂ΢ǵΰڂ́ɿڂɂ́˪˪ͽ˱ʡɂǵͮʡ́˱ڂȻɟͮ΢ɟɟ˱ڂͮʎɟ˪ڂʡ͝ڂȻΰڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮ͝ձ Ɨʎʡ˱˅ʡ˱ʄڂ΢ʡͮʎڂǵڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟڂ˪ʡ˱Ɏ͝ɟͮڂԲɟΞɟ˱ڂʡ˱ڂǵڂ˪́˱́ˍʡͮʎʡɂڂ̵̿́ʽɟɂͮԳڂ΢ʡˍˍڂȻɟ ǵ˱ڂǵɎΞǵ˱ͮǵʄɟڂʡ˱ڂˍǵ̿ʄɟ̿ڂ̵̿́ʽɟɂͮ͝ձڂ̿ɟʄڂǓ́ͽ˱ʄڂ΢ǵ̿˱͝ڂǵȻ́ͽͮڂͮʎɟڂɎǵ˱ʄɟ̿͝ڂ́ɿ ͮ̿ΰʡ˱ʄڂͮ́ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂɟڂɟΞɟ̿ΰͮʎʡ˱ʄڂ΢ʡͮʎʡ˱ڂǵڂ̵̿́ʽɟɂͮմڂͮʎɟ̿ɟ՟͝ڂǵڂ͝ʡʄ˱ʡɿʡɂǵ˱ͮ ́Ξɟ̿ʎɟǵɎڂͮʎǵͮڂɎ́ɟ͝˱՟ͮڂǵˍ΢ǵΰ͝ڂ́ɿɿɟ̿ڂɟ˱́ͽʄʎڂȻɟ˱ɟɿʡͮ͝հڂǵ˱Ɏڂΰ́ͽڂ˱ɟɟɎڂͮ́ڂȻɟ ɂǵ̿ɟɿͽˍڂǵȻ́ͽͮڂͮʎɟڂǵɎɎɟɎڂɂ́ͮ͝ڂ́ɿڂͽ͝ʡ˱ʄڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄձڂŴ̿́ʽɟɂͮ͝ڂͮʎǵͮڂǵ̵̵ˍΰ ɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɟΞɟ̿ΰ΢ʎɟ̿ɟڂ΢ʡͮʎ́ͽͮڂʄʡΞʡ˱ʄڂʡͮڂǵڂ͝ɟɂ́˱Ɏڂͮʎ́ͽʄʎͮڂ́ɿͮɟ˱ڂɿǵʡˍ Ȼɟɂǵͽ͝ɟڂ́ɿڂͮʎɟڂͽ˱˱ɟɂɟ͝͝ǵ̿ΰڂɂ́˪̵ˍɟΫʡͮΰձڂ̿ɟʄڂ͝ǵΰ͝ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂʡ͝˱՟ͮڂǵ ɿ̿ǵ˪ɟ΢́̿˅ڂȻͽͮڂ̿ǵͮʎɟ̿ڂǵڂ̵ǵͮͮɟ̿˱ڂΰ́ͽڂ͝ʎ́ͽˍɎڂǵ̵̵ˍΰڂ́˱ˍΰڂʡ˱ڂͮʎ́͝ɟڂ̵ǵ̿ͮ͝ڂ́ɿ ΰ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂ΢ʎɟ̿ɟڂʡͮڂ˪ǵ˅ɟ͝ڂ͝ɟ˱͝ɟձ Ɖͽ̿ɟհڂͮʎǵͮڂ˪ɟǵ˱͝ڂͮʎɟ̿ɟ՟͝ڂ́͝˪ɟڂǵɎɎʡͮʡ́˱ǵˍڂ́Ξɟ̿ʎɟǵɎڂͮ́ڂ˪ǵ˱ǵʄʡ˱ʄڂͮʎɟ ɂ́˪˪ͽ˱ʡɂǵͮʡ́˱ڂȻɟͮ΢ɟɟ˱ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂǵ˱ɎڂHżƣSڂ̵ǵ̿ͮ͝հڂȻͽͮڂʡͮ՟͝ڂǵڂ̵̿ʡɂɟ ΢́̿ͮʎڂ̵ǵΰʡ˱ʄڂͮ́ڂ˅ɟɟ̵ڂΰ́ͽ̿ڂ͝ΰͮ͝ɟ˪ڂ͝ͽͮ͝ǵʡ˱ǵȻˍɟڂʡ˱ڂͮʎɟڂˍ́˱ʄڂ̿ͽ˱ձ


ԇԅձڂSɟ̵ˍ́ΰ˪ɟ˱ͮڂƉͮ̿ǵͮɟʄʡɟ͝ ԇԅԇ ڂ̵ǵ̿ͮڂ́ɿڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂͮʎǵͮڂ˪ʡʄʎͮڂ͝ɟɟ˪ڂɎǵͽ˱ͮʡ˱ʄڂǵͮڂɿʡ̿ͮ͝ڂʡ͝ڂɎɟǵˍʡ˱ʄڂ΢ʡͮʎ ǵɂͮͽǵˍˍΰڂɎɟ̵ˍ́ΰʡ˱ʄڂɂ́Ɏɟڂͮ́ڂ̵̿́Ɏͽɂͮʡ́˱ձڂǆɟ՟Ξɟڂǵˍ̿ɟǵɎΰڂͮ́ͽɂʎɟɎڂͮʎʡ͝ڂ̵ͮ́ʡɂڂǵ ˍʡͮͮˍɟڂȻʡͮڂ΢ʎɟ˱ڂɎʡ͝ɂͽ͝͝ʡ˱ʄڂɟΞɟ˱ͮڂΞɟ̿͝ʡ́˱ʡ˱ʄհڂȻͽͮڂͮʎɟ̿ɟڂǵ̿ɟڂ́͝˪ɟڂ˪́̿ɟ ͮʎʡ˱ʄ͝ڂͮ́ڂȻɟڂ͝ǵʡɎձ ʡ̿ͮ͝ڂ́ɿڂǵˍˍհڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂɎ́ɟ͝˱՟ͮڂ˪ǵ˅ɟڂɟΞɟ̿ΰͮʎʡ˱ʄڂ˪́̿ɟڂɎʡɿɿʡɂͽˍͮڂ΢ʎɟ˱ڂʡͮ ɂ́˪ɟ͝ڂͮ́ڂɎɟ̵ˍ́ΰʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂ̵̿́Ɏͽɂͮʡ́˱ձڂÄ˱ڂɿǵɂͮհڂ́͝˪ɟڂ̵ǵ̿ͮ͝ڂȻɟɂ́˪ɟ ͝ʡʄ˱ʡɿʡɂǵ˱ͮˍΰڂɟǵ͝ʡɟ̿ձ H́˱͝ʡɎɟ̿ڂͮʎɟڂ΢̿ʡͮɟڂ˪́Ɏɟˍڂɿ́̿ڂǵڂ˪́˪ɟ˱ͮձڂ^Ξɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮڂʎǵ̵̵ɟ˱͝ڂȻɟɿ́̿ɟ ɟΞɟ˱ͮ͝ڂǵ̿ɟڂǵɂͮͽǵˍˍΰڂͮ́̿͝ɟɎմڂɂ́˪˪ǵ˱Ɏ͝ڂ́̿ڂǵɂͮʡ́˱͝հڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂǵ˱Ɏ ͮʎɟʡ̿ڂͮ͝ǵͮɟڂ˪ǵ˱ǵʄɟ˪ɟ˱ͮڂ́̿ڂ̿ɟǵɂͮ́̿͝ձڂˍˍڂɂ́Ɏɟڂʡ˱ڂͮʎʡ͝ڂˍǵΰɟ̿ڂԲ˪́ͮ͝ڂˍʡ˅ɟˍΰ ̿ɟ̵̿ɟ͝ɟ˱ͮʡ˱ʄڂͮʎɟڂȻɟͮͮɟ̿ڂ̵ǵ̿ͮڂ́ɿڂ́ͽ̿ڂȻͽ͝ʡ˱ɟ͝͝ڂˍ́ʄʡɂԳڂɂǵ˱ڂȻɟڂɂʎǵ˱ʄɟɎڂǵ˱Ɏ Ɏɟ̵ˍ́ΰɟɎڂ΢ʡͮʎ́ͽͮڂǵ˱ΰڂ͝ʡʄ˱ʡɿʡɂǵ˱ͮڂ̵̿́Ȼˍɟ˪͝ձڂƉ́ڂˍ́˱ʄڂǵ͝ڂ΢ɟ՟̿ɟڂǵȻˍɟڂͮ́ ʡ˱ͮɟ̵̿̿ɟͮڂͮʎɟڂ́̿ʡʄʡ˱ǵˍڂɟΞɟ˱ͮ͝հڂ΢ɟڂɂǵ˱ڂɂʎǵ˱ʄɟڂˍ́ʄʡɂڂǵȻ́ͽͮڂʡ˱˱ɟ̿ڂͮ͝ǵͮɟ ˪ǵ˱ǵʄɟ˪ɟ˱ͮڂʡ˱ڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂ́̿ڂ̿ɟ΢ʡ̿ɟڂɂ́˪˪ǵ˱Ɏ͝ڂ΢ʎǵͮɟΞɟ̿ڂ΢ǵΰڂ΢ɟ ΢ǵ˱ͮձ ľ˱ڂͮʎɟڂ́ͮʎɟ̿ڂʎǵ˱Ɏհڂ˪ǵ˅ʡ˱ʄڂɂʎǵ˱ʄɟ͝ڂͮ́ڂɟΞɟ˱ͮ͝ڂ́̿ڂ̵̿́ʽɟɂͮʡ́˱͝ڂɎ́ڂ̿ɟ̻ͽʡ̿ɟ ɂǵ̿ɟɿͽˍڂͮʎ́ͽʄʎͮڂǵȻ́ͽͮڂǵڂ˪ʡʄ̿ǵͮʡ́˱ڂ̵̿́ɂɟ͝͝ձ


ԇԅձڂSɟ̵ˍ́ΰ˪ɟ˱ͮڂƉͮ̿ǵͮɟʄʡɟ͝ ԇԅԉ ^Ξɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ˪ǵ˅ɟ͝ڂʡͮڂɟǵ͝ʡɟ̿ڂͮ́ڂ̿ɟǵ́͝˱ڂǵȻ́ͽͮڂ˪ʡʄ̿ǵͮʡ́˱͝ڂȻɟɂǵͽ͝ɟ ͮʎɟ̿ɟ՟͝ڂ͝ͽɂʎڂǵڂɂˍɟǵ˱ڂȻ́ͽ˱Ɏǵ̿ΰհڂǵ˱Ɏڂ΢ɟ՟̿ɟڂǵˍ΢ǵΰ͝ڂʄͽǵ̿ǵ˱ͮɟɟɎڂͮʎǵͮڂɟΞɟ˱ͮ͝ ǵ̿ɟڂͮʎɟڂ́˱ˍΰڂ́͝ͽ̿ɂɟڂ́ɿڂͮ̿ͽͮʎձڂH́˪̵ǵ̿ɟڂͮʎǵͮڂͮ́ڂͮʎɟڂHżƣSڂǵ̵̵̿́ǵɂʎڂǵ˱Ɏ ʡ˪ǵʄʡ˱ɟڂͮʎɟ̿ɟ՟͝ڂǵ˱ڂʡ˪̵́̿ͮǵ˱ͮڂɂʎǵ˱ʄɟڂͮ́ڂͮʎɟڂͮ͝ǵͮɟڂɿˍ́΢ձڂHʎǵ˱ɂɟ͝ڂǵ̿ɟڂ΢ɟ՟ˍˍ ˱ɟɟɎڂͮ́ڂ΢̿ʡͮɟڂǵɂͮͽǵˍڂɎǵͮǵȻǵ͝ɟڂ˪ʡʄ̿ǵͮʡ́˱͝ڂȻɟɂǵͽ͝ɟڂͮ͝ǵͮɟڂʡ͝ڂԲʡ˱ڂ̵ǵ̿ͮԳ Ɏɟͮɟ̿˪ʡ˱ɟɎڂȻΰڂɎǵͮǵڂͮ́̿͝ɟɎڂʡ˱ڂǵڂHżƣSڂ˪́Ɏɟˍ՟͝ڂͮǵȻˍɟձ Ɖͮʡˍˍհڂͮʎɟ̿ɟ՟͝ڂ˱́ڂɎɟ˱ΰʡ˱ʄմڂ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂɟΞɟ˱ͮ͝ڂ́̿ڂ̵̿́ʽɟɂͮʡ́˱͝հ ˪ʡʄ̿ǵͮʡ́˱͝ڂɂǵ˱ڂȻɟڂ̻ͽʡͮɟڂǵڂȻʡͮڂ˪́̿ɟڂɎʡɿɿʡɂͽˍͮڂɂ́˪̵ǵ̿ɟɎڂͮ́ڂHżƣSձڂH́˱͝ʡɎɟ̿ڂǵ ͝ΰͮ͝ɟ˪ڂͮʎǵͮ՟͝ڂȻɟɟ˱ڂ̿ͽ˱˱ʡ˱ʄڂʡ˱ڂ̵̿́Ɏͽɂͮʡ́˱ڂɿ́̿ڂ͝ɟΞɟ̿ǵˍڂΰɟǵ̿͝հڂ΢ʡͮʎڂ˪ʡˍˍʡ́˱͝ڂ́ɿ ɟΞɟ˱ͮ͝հڂǵ˱Ɏڂ́͝˪ɟڂ̵̿́ʽɟɂͮʡ́˱͝ڂʎǵΞɟڂͮ́ڂȻɟڂ̿ɟȻͽʡˍͮڂɿ̿́˪ڂ͝ɂ̿ǵͮɂʎձڂƉͽɂʎڂǵ ˪ʡʄ̿ǵͮʡ́˱ڂɂ́ͽˍɎڂ̵́ͮɟ˱ͮʡǵˍˍΰڂͮǵ˅ɟڂʎ́ͽ̿͝հڂ́͝˪ɟͮʡ˪ɟ͝ڂɟΞɟ˱ڂɎǵΰ͝ڂͮ́ڂɿʡ˱ʡ͝ʎձ Ɨʎ́͝ɟڂɂǵ͝ɟ͝ڂ̿ɟ̻ͽʡ̿ɟڂǵڂ˪́̿ɟڂɟˍǵȻ́̿ǵͮɟڂǵ̵̵̿́ǵɂʎڂͮʎǵ˱ڂ͝ʡ˪̵ˍΰڂ̵ͽͮͮʡ˱ʄڂΰ́ͽ̿ ǵ̵̵ˍʡɂǵͮʡ́˱ڂ́ɿɿˍʡ˱ɟڂǵ͝ڂˍ́˱ʄڂǵ͝ڂ˪ʡʄ̿ǵͮʡ́˱͝ڂǵ̿ɟڂ̿ͽ˱˱ʡ˱ʄձ ǆɟ՟Ξɟڂǵˍ̿ɟǵɎΰڂɎʡ͝ɂͽ͝͝ɟɎڂ́˱ɟڂ̿́Ȼͽͮ͝ڂ́͝ˍͽͮʡ́˱ڂȻɟɿ́̿ɟմڂͽ͝ʡ˱ʄڂǵڂɂ̵́ΰՈ̿ɟ̵ˍǵɂɟ ͮ̿͝ǵͮɟʄΰڂͮ́ڂ̿ɟ΢̿ʡͮɟڂɟΞɟ˱ͮ͝ڂʡ˱ͮ́ڂǵڂ˱ɟ΢ڂͮ̿͝ɟǵ˪ڂ΢ʡͮʎڂ˱ɟ΢ڂ̵̿́ʽɟɂͮ́̿͝հڂ΢ʎʡˍɟ ˅ɟɟ̵ʡ˱ʄڂͮʎɟڂǵ̵̵ˍʡɂǵͮʡ́˱ڂ̿ͽ˱˱ʡ˱ʄձڂ˱́ͮʎɟ̿ڂǵ̵̵̿́ǵɂʎڂɂ́ͽˍɎڂȻɟڂͮ́ڂ̵͝ʡ˱ڂͽ̵ڂǵ ɂ̵́ΰڂ́ɿڂͮʎɟڂ΢ʎ́ˍɟڂǵ̵̵ˍʡɂǵͮʡ́˱հڂɎ́ڂǵˍˍڂͮʎɟڂ˪ʡʄ̿ǵͮʡ́˱͝ڂ́˱ڂͮʎǵͮڂ́˱ɟհڂǵ˱Ɏڂ͝ɟ˱Ɏ ˱ɟ΢ڂɟΞɟ˱ͮ͝ڂͮ́ڂȻ́ͮʎڂգ˱́Ɏɟ͝դڂ΢ʎʡˍɟڂͮʎɟڂ˪ʡʄ̿ǵͮʡ́˱ڂʡ͝ڂʡ˱ڂ̵̿́ʄ̿ɟ͝͝ձڂǓ́ͽڂɂǵ˱ ͝ɟɟڂ΢ʎΰڂǵڂ˪ʡɂ̿́͝ɟ̿Ξʡɂɟڂǵ̿ɂʎʡͮɟɂͮͽ̿ɟڂ˪ʡʄʎͮڂȻɟڂͽ͝ɟɿͽˍڂʎɟ̿ɟձڂÄɿڂΰ́ͽ̿ ǵ̵̵ˍʡɂǵͮʡ́˱ڂʡ͝ڂǵˍ̿ɟǵɎΰڂȻͽʡˍͮڂͮ́ڂȻɟڂʎ́̿ʡφ́˱ͮǵˍˍΰڂ͝ɂǵˍǵȻˍɟհڂͮʎɟ̿ɟ՟͝ڂˍʡͮͮˍɟڂͮ́ڂ˱́ ́Ξɟ̿ʎɟǵɎڂʡ˱ڂͽ͝ʡ˱ʄڂ͝ͽɂʎڂǵ˱ڂǵ̵̵̿́ǵɂʎձ @ɟɿ́̿ɟڂɂ́˱͝ʡɎɟ̿ʡ˱ʄڂͮʎ́͝ɟڂɂ́˪̵ˍɟΫڂ́͝ˍͽͮʡ́˱͝ڂͮʎ́ͽʄʎհڂ˪ǵΰȻɟڂʡͮ՟͝ڂǵˍ̿ɟǵɎΰ ʄ́́Ɏڂɟ˱́ͽʄʎڂͮ́ڂɂǵ̿ɟɿͽˍˍΰڂɂ̿ǵɿͮڂǵڂ˪ʡʄ̿ǵͮʡ́˱ڂ̵ǵͮʎձڂÄɿڂΰ́ͽڂ˅˱́΢ڂͮʎǵͮڂǵ ̵̿́ʽɟɂͮ́̿՟͝ڂ́˱ˍΰڂʡ˱ͮɟ̿ɟͮ͝ɟɎڂʡ˱ڂǵڂ̵͝ɟɂʡɿʡɂڂ͝ɟͮڂ́ɿڂɟΞɟ˱ͮ͝հڂΰ́ͽڂɂ́ͽˍɎڂɿʡˍͮɟ̿ڂͮʎɟ˪ Ȼɟɿ́̿ɟڂ̿ɟ̵ˍǵΰʡ˱ʄձڂÄɿڂͮʎɟڂɂʎǵ˱ʄɟڂ́˱ˍΰڂǵ̵̵ˍʡɟ͝ڂͮ́ڂɟΞɟ˱ͮ͝ڂɂ̿ɟǵͮɟɎڂʡ˱ڂͮʎɟڂˍǵͮ͝ ΰɟǵ̿հڂΰ́ͽڂɂ́ͽˍɎڂͮʎ̿́΢ڂǵ΢ǵΰڂǵˍˍڂ̵̿́ʽɟɂͮʡ́˱͝ڂɿ́̿ڂͮʎǵͮڂ̵ɟ̿ʡ́Ɏڂǵ˱Ɏڂ̿ɟ̵ˍǵΰڂ́˱ˍΰ ͮʎɟڂɟΞɟ˱ͮ͝ڂ΢ʡͮʎʡ˱ڂͮʎǵͮڂΰɟǵ̿ձڂ@ΰڂɂǵ̿ɟɿͽˍˍΰڂͮʎʡ˱˅ʡ˱ʄڂǵȻ́ͽͮڂ΢ʎǵͮڂɎǵͮǵڂͮ́ ˪ʡʄ̿ǵͮɟհڂΰ́ͽڂɂǵ˱ڂ͝ʡʄ˱ʡɿʡɂǵ˱ͮˍΰڂ̿ɟɎͽɂɟڂͮʎɟڂ˪ʡʄ̿ǵͮʡ́˱ڂɂ́ͮ͝ڂǵ˱Ɏڂͮʡ˪ɟձ


ԇԅձڂSɟ̵ˍ́ΰ˪ɟ˱ͮڂƉͮ̿ǵͮɟʄʡɟ͝ ԇԅԊ ̿ǵ˱˅ڂɎɟڂć́˱ʄɟڂ˪ǵʡ˱ͮǵʡ˱͝ڂ^Ξɟ˱ͮƉǵͽɂɟհڂǵڂɿ̿ǵ˪ɟ΢́̿˅Ոǵʄ˱́ͮ͝ʡɂڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄڂˍʡȻ̿ǵ̿ΰձڂ ɟڂ͝ʎǵ̿ɟ͝ڂ́͝˪ɟڂʡ˱ͮɟ̿ɟͮ͝ʡ˱ʄڂͮʎ́ͽʄʎͮ͝ڂǵȻ́ͽͮڂ̿ɟȻͽʡˍɎʡ˱ʄ ̵̿́ʽɟɂͮʡ́˱͝ڂ́˱ڂɟΞɟ˱ͮ͝ǵͽɂɟձʡ́մ ̿ǵ˱˅ڂʡ͝ڂʄʡΞʡ˱ʄڂͮʎɟڂ˪́ͮ͝ڂΞǵˍͽǵȻˍɟڂ̵ʡɟɂɟڂ́ɿڂǵɎΞʡɂɟڂ΢ʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ Ɏɟǵˍʡ˱ʄڂ΢ʡͮʎڂɂʎǵ˱ʄɟڂʡ˱ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪͝մڂɎ́˱՟ͮڂˍ́́˅ڂɿ́̿ڂǵڂʄɟ˱ɟ̿ʡɂ ́͝ˍͽͮʡ́˱ڂȻɟɂǵͽ͝ɟڂͮʎɟ̿ɟڂʡ͝˱՟ͮڂ́˱ɟձڂǓ́ͽ՟ˍˍڂ͝ǵΞɟڂ˪́̿ɟڂͮʡ˪ɟڂȻΰڂɂǵ̿ɟɿͽˍˍΰڂˍǵΰʡ˱ʄ ́ͽͮڂǵڂ˪ʡʄ̿ǵͮʡ́˱ڂ̵ǵͮʎڂͮʎǵͮڂɿʡͮ͝ڂΰ́ͽ̿ڂ˱ɟɟɎ͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂȻɟʡ˱ʄڂ̵ͽ͝ʎɟɎڂʡ˱ͮ́ڂǵ ɂ́̿˱ɟ̿ڂȻΰڂǵڂɿ̿ǵ˪ɟ΢́̿˅ձ żɟȻͽʡˍɎʡ˱ʄڂ̵̿́ʽɟɂͮʡ́˱͝ڂʡ͝ڂ́˱ɟڂ́ɿڂͮʎɟڂ˪́̿ɟڂɂ́˪̵ˍʡɂǵͮɟɎڂ͝ͽȻʽɟɂͮ͝ڂʡ˱ڂɟΞɟ˱ͮ ́͝ͽ̿ɂʡ˱ʄձڂ^Ξɟ˱ͮƉǵͽɂɟڂͮǵ˅ɟ͝ڂǵ˱ڂͽ˱ɂ́˪˪́˱ڂǵ̵̵̿́ǵɂʎڂͮ́ڂͮǵɂ˅ˍɟڂͮʎʡ͝ ̵̿́Ȼˍɟ˪մڂʡͮڂɎ́ɟ͝ڂ˱́ͮڂͮǵɂ˅ˍɟڂͮʎɟڂ̵̿́Ȼˍɟ˪ձ ɟ˱ɟ̿ʡɂڂ̿ɟȻͽʡˍɎڂͮ́́ˍʡ˱ʄڂʡ͝ڂΞɟ̿ΰڂɂ́˪̵ˍɟΫڂǵ˱Ɏڂʡ˪̵́͝ɟ͝ڂ́͝˪ɟڂǵɎɎʡͮʡ́˱ǵˍ ɂ́˱ͮ̿͝ǵʡ˱ͮ͝ձڂ^Ξɟ˱ڂͮʎɟ˱հڂʄɟ˱ɟ̿ʡɂڂͮ́́ˍʡ˱ʄڂ΢ʡˍˍڂ̵̿́ȻǵȻˍΰڂɂ́Ξɟ̿ڂǵȻ́ͽͮڂԏԅِڂ́ɿ ͮʎɟڂͽ͝ɟՈɂǵ͝ɟ͝ձ


ԇԅձڂSɟ̵ˍ́ΰ˪ɟ˱ͮڂƉͮ̿ǵͮɟʄʡɟ͝ ԇԅԋ Ä˱ڂ̵̿ǵɂͮʡɂɟհڂͮʎʡ͝ڂɂ́ͽˍɎڂȻɟڂǵ͝ڂ͝ʡ˪̵ˍɟڂǵڂ͝ɂ̿ʡ̵ͮڂˍʡ˅ɟڂͮʎʡ͝ڂ́˱ɟձڂÄ˱ڂʡͮհڂ΢ɟڂɿʡ̿ͮ͝ ɂˍɟǵ˱ڂͮʎɟڂ̵̿́ʽɟɂͮʡ́˱ڂͮǵȻˍɟ͝հڂ˱ɟΫͮڂ̿ɟͮ̿ʡɟΞɟڂͮʎɟڂ̿ɟˍɟΞǵ˱ͮڂɟΞɟ˱ͮ͝հڂǵ˱Ɏڂͮʎɟ˱ ̿ɟ̵ˍǵΰڂͮʎɟ˪ڂ́˱ڂͮʎɟڂ̵̿́ʽɟɂͮ́̿͝մ


class CartReplay 4 public function _inveke(): void { Bi: tableC(new CartItem())—getTabte())—adeLete(); : table((new Cart())agetTable()) delete (); Storedévent:: query() uhereIn('event’, [ CartInitialized::class, CartItemAdded:: class, CartItemRenoved:: class, CartCheckeddut ::class, cartFailed::class, cartPaid::class, ShippingCostsAdded:: class, ShippingCostsRenoved::class, CouponUsed:: class, CouponResoved:: class, D orderBy( ‘created at") chunk (4908, function (CoLlection $data): void 4 foreach (L app(CartItesProjector::class), app(CartProjector::elass), ] as projector) ¢ Sdataeach( fn (Storedévent $storedévent) => Sprojector—rapply($storedé vent) vu yi:


ԇԅձڂSɟ̵ˍ́ΰ˪ɟ˱ͮڂƉͮ̿ǵͮɟʄʡɟ͝ ԇԅԎ Äڂɿʡ˱Ɏڂͮʎǵͮڂ͝ͽɂʎڂɂͽͮ́͝˪ڂ˪ʡʄ̿ǵͮʡ́˱ڂ͝ɂ̿ʡ̵ͮ͝ڂǵ̿ɟ˱՟ͮڂɎʡɿɿʡɂͽˍͮڂͮ́ڂ΢̿ʡͮɟڂǵ˱Ɏڂ́ɿɿɟ̿ ΰ́ͽڂ˪ͽɂʎڂ˪́̿ɟڂɿˍɟΫʡȻʡˍʡͮΰڂͮ́ڂɎ́ڂɟΫǵɂͮˍΰڂ΢ʎǵͮڂΰ́ͽڂ΢ǵ˱ͮڂͮ́հڂ΢ʡͮʎ́ͽͮڂǵ˱ΰ ́Ξɟ̿ʎɟǵɎձ ǆʎɟ˱ڂʡͮڂɂ́˪ɟ͝ڂͮ́ڂɎɟ̵ˍ́ΰ˪ɟ˱ͮڂͮ̿͝ǵͮɟʄʡɟ͝ڂ΢ʡͮʎڂɎʡͮ̿͝ʡȻͽͮɟɎڂ͝ΰͮ͝ɟ˪͝հڂÄڂ́˱ɂɟ ǵʄǵʡ˱ڂ΢́ͽˍɎڂ̿ɟɂ́˪˪ɟ˱Ɏڂġǵͮͮʎʡǵ͝ڂĩ́Ȼǵɂ˅՟͝ڂȻ́́˅ڂգġʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂɿ́̿ ^Ξɟ̿ΰ́˱ɟդձڂƗǵ˅ʡ˱ʄڂǵڂɎɟɟ̵ڂɎʡΞɟڂʡ˱ͮ́ڂͮʎʡ͝ڂ̵ͮ́ʡɂڂ΢́ͽˍɎڂȻɟڂ́ͽͮڂ́ɿڂͮʎɟڂ͝ɂ̵́ɟڂ́ɿ ͮʎʡ͝ڂȻ́́˅հڂȻͽͮڂġǵͮͮʎʡǵ͝ڂʎǵ͝ڂˍ́ͮ͝ڂ́ɿڂʄ́́Ɏڂͮʎʡ˱ʄ͝ڂͮ́ڂ͝ǵΰڂǵȻ́ͽͮ ˪ʡɂ̿́͝ɟ̿Ξʡɂɟ͝ڂʡ˱ڂʄɟ˱ɟ̿ǵˍڂǵ˱Ɏڂͽ͝ɟ͝ڂͮʎɟ˪ڂ΢ʡͮʎڂǵ˱ڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎ ǵ̿ɂʎʡͮɟɂͮͽ̿ɟձ ġΰڂ̿ɟɂ́˪˪ɟ˱Ɏǵͮʡ́˱ڂʡ͝ڂͮ́ڂȻɟڂ΢ǵ̿ΰڂ˱́ͮڂͮ́ڂ́Ξɟ̿Ոɟ˱ʄʡ˱ɟɟ̿ڂΰ́ͽ̿ڂɎɟ̵ˍ́ΰ˪ɟ˱ͮ ̵̿́ɂɟ͝͝հڂǵ͝ڂͮʎɟڂɟǵ͝ʡɟͮ͝ڂ́͝ˍͽͮʡ́˱ڂʡ͝հڂʡ˱ڂ˪ǵ˱ΰڂɂǵ͝ɟ͝հڂͮʎɟڂȻɟͮ͝ձ


ԇԆձڂĩ́ͮɟ͝ڂ́˱ڂ^Ξɟ˱ͮڂƉͮ́̿˪ʡ˱ʄ ԇԅԏ ľ˱ɟڂ́ɿڂͮʎɟڂ˅ɟΰڂȻͽʡˍɎʡ˱ʄڂȻˍ́ɂ˅͝ڂʡ˱ڂˍɟǵ̿˱ʡ˱ʄڂǵȻ́ͽͮڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂǵ˱Ɏ ȻͽʡˍɎʡ˱ʄڂɟΞɟ˱ͮՈ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪͝ڂ΢ǵ͝ڂ́ͽ̿ڂɟΞɟ˱ͮڂɿˍ́΢ڂɎʡǵʄ̿ǵ˪ձڂÄͮ ̵ͽ̵̿́͝ɟɿͽˍˍΰڂʄ̿ɟ΢ڂͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅ձڂġΰڂʄ́ǵˍڂ΢ǵ͝ڂͮ́ڂ˪ʡ˪ʡɂڂ́͝˪ɟڂ́ɿ ͮʎɟڂɂʎǵ̿ǵɂͮɟ̿ʡͮ͝ʡɂ͝ڂ́ɿڂ̿ɟǵˍՈ΢́̿ˍɎڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄմڂʡ˱ɂ̿ɟ˪ɟ˱ͮǵˍڂɎʡ͝ɂ́Ξɟ̿ΰ ́Ξɟ̿ڂͮʡ˪ɟձ Ɨʎɟ̿ɟڂǵ̿ɟڂ́͝˪ɟڂ˱́ͮɟ͝ڂͮ́ڂȻɟڂ˪ǵɎɟڂǵȻ́ͽͮڂʎ́΢ڂ΢ɟڂͽ͝ɟɎڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄ ͮʎ́ͽʄʎհڂǵ˱ɎڂÄڂ΢ǵ˱ͮڂͮ́ڂ̵͝ɟ˱Ɏڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂ͝ʎǵ̿ʡ˱ʄڂͮʎɟ˪ձ ǆɟڂͽ͝ɟɎڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂɿ̿́˪ڂǵڂͮɟɂʎ˱ʡɂǵˍڂ̵́ʡ˱ͮڂ́ɿڂΞʡɟ΢մڂ΢ɟڂǵˍ̿ɟǵɎΰڂ˅˱ɟ΢ ΢ʎǵͮڂ́͝ˍͽͮʡ́˱ڂ΢ɟڂ΢ɟ̿ɟڂ΢́̿˅ʡ˱ʄڂͮ́΢ǵ̿Ɏ͝ڂǵ˱Ɏڂ΢ʎǵͮڂ˅ʡ˱Ɏڂ́ɿڂǵ̿ɂʎʡͮɟɂͮͽ̿ɟڂǵ˱Ɏ ̵ǵͮͮɟ̿˱͝ڂ΢ɟ՟Ɏڂͽ͝ɟձ Ɨʎɟڂ́̿ʡʄʡ˱ǵˍڂʄ́ǵˍڂ́ɿڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂʡ͝ڂͮ́ڂ˱́ͮڂͮʎʡ˱˅ڂǵȻ́ͽͮڂͮɟɂʎ˱ʡɂǵˍ ʡ˪̵ˍɟ˪ɟ˱ͮǵͮʡ́˱͝հڂȻͽͮڂ́˱ˍΰڂǵȻ́ͽͮڂͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ڂ̵̿́ɂɟ͝͝ɟ͝ձڂÄɎɟǵˍˍΰհڂΰ́ͽ՟Ɏ ʄǵͮʎɟ̿ڂ΢ʡͮʎڂǵˍˍڂͮ͝ǵ˅ɟʎ́ˍɎɟ̿͝ڂʡ˱ڂǵڂ̿́́˪ڂǵ˱Ɏڂ̵͝ɟ˱ɎڂǵڂɎǵΰڂ́̿ڂ͝ɟΞɟ̿ǵˍ ˪ǵ̵̵ʡ˱ʄڂ́ͽͮڂɟΞɟ̿ΰͮʎʡ˱ʄڂͮʎǵͮ՟͝ڂ̿ɟˍɟΞǵ˱ͮڂͮ́ڂͮʎɟڂȻͽ͝ʡ˱ɟ͝͝ڂǵ˱Ɏڂʡͮ͝ ͮ͝ǵ˅ɟʎ́ˍɎɟ̿͝ձ Äͮڂ΢ǵ͝˱՟ͮڂͮʎɟڂʡ˱ͮɟ˱ͮʡ́˱ڂ́ɿڂˍȻɟ̿ͮ́ڂ@̿ǵ˱Ɏ́ˍʡ˱ʡհڂͮʎɟڂʡ˱Ξɟ˱ͮ́̿ڂ́ɿڂɟΞɟ˱ͮ ͮ́̿͝˪ʡ˱ʄհڂͮ́ڂʎǵΞɟڂ́͝ڂ˪ǵ˱ΰڂ͝ʡ˪ʡˍǵ̿ʡͮʡɟ͝ڂȻɟͮ΢ɟɟ˱ڂʎʡ͝ڂɎʡǵʄ̿ǵ˪͝ڂǵ˱ɎڂɟΞɟ˱ͮՈ ́͝ͽ̿ɂɟɎڂ͝ΰͮ͝ɟ˪͝նڂͮʎǵͮڂʽͽͮ͝ڂʎǵ̵̵ɟ˱ɟɎڂͮ́ڂȻɟڂǵڂ͝ʡɎɟڂɟɿɿɟɂͮڂ́ɿڂգͮʎʡ˱˅ʡ˱ʄڂ΢ʡͮʎ ɟΞɟ˱ͮ͝դձ


ԇԆձڂĩ́ͮɟ͝ڂ́˱ڂ^Ξɟ˱ͮڂƉͮ́̿˪ʡ˱ʄ ԇԅԐ Äɿڂΰ́ͽ՟̿ɟڂɎ́ʡ˱ʄڂǵڂ̿ɟǵˍڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂ΢́̿˅͝ʎ̵́ڂ΢ʡͮʎڂǵڂɂˍʡɟ˱ͮհڂʡͮڂ΢́ͽˍɎڂȻɟ ˪ΰڂ̿ɟɂ́˪˪ɟ˱Ɏǵͮʡ́˱ڂͮ́ڂ˅ɟɟ̵ڂͮʎʡ͝ڂʄ́ǵˍڂʡ˱ڂ˪ʡ˱Ɏմڂ΢ʎǵͮڂ˪ǵͮͮɟ̿͝ڂʡ͝ Ɏʡ͝ɂ́Ξɟ̿ʡ˱ʄڂʎ́΢ڂǵڂ̵̿́ɂɟ͝͝ڂ΢́̿˅͝ڂՈڂ˱́ͮڂʎ́΢ڂͮ́ڂʡ˪̵ˍɟ˪ɟ˱ͮڂ́͝ˍͽͮʡ́˱͝ ͮɟɂʎ˱ʡɂǵˍˍΰձ Ɨʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅հڂ΢ɟ՟Ξɟڂͽ͝ɟɎڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂʡ˱ڂǵ˱́ͮʎɟ̿ڂ΢ǵΰڂͮʎǵ˱ ˍȻɟ̿ͮ́ڂ˪ɟǵ˱ͮڂʡͮڂɿ́̿ձڂ ɟڂ͝ǵʡɎڂͮʎ́ͽʄʎհڂͮʎǵͮڂͮʎɟ̿ɟڂǵ̿ɟڂΞɟ̿ΰڂɿɟ΢ڂ̿ͽˍɟ͝ڂͮ́ڂ΢ʎǵͮ ʎɟڂɂǵˍˍ͝ڂգͮʎɟڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄڂʄǵ˪ɟդհڂ́͝ڂÄ՟˪ڂɂ́˱ɿʡɎɟ˱ͮڂʡ˱ڂʎǵΞʡ˱ʄڂͽ͝ɟɎڂʡͮڂʡ˱ڂǵ ΢ǵΰڂͮʎǵͮڂ΢́̿˅ɟɎڂɿ́̿ڂͽ͝ձ Ä˱ڂɿǵɂͮհڂÄ՟Ɏڂ͝ǵΰڂȻ́ͮʎڂͮɟɂʎ˱ʡ̻ͽɟ͝ڂʎǵΞɟڂͮʎɟʡ̿ڂΞǵˍͽɟմڂ˪ǵ̵̵ʡ˱ʄڂȻͽ͝ʡ˱ɟ͝͝ ̵̿́ɂɟ͝͝ɟ͝ڂ΢ʡͮʎڂǵˍˍڂͮ͝ǵ˅ɟʎ́ˍɎɟ̿͝հڂǵ͝ڂ΢ɟˍˍڂǵ͝ڂͽ͝ʡ˱ʄڂͮ͝ʡɂ˅ΰڂ˱́ͮɟ͝ڂͮ́ڂ˪́Ɏɟˍ ͝ΰͮ͝ɟ˪ڂǵ̿ɂʎʡͮɟɂͮͽ̿ɟձ ˱́ͮʎɟ̿ڂɎʡɿɿɟ̿ɟ˱ɂɟڂΰ́ͽ՟ˍˍڂ˱́ͮɟڂ΢ʡͮʎڂͮʎɟڂͮ̿ǵɎʡͮʡ́˱ǵˍڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄ ǵ̵̵̿́ǵɂʎڂʡ͝ڂͮʎɟڂɿǵɂͮڂͮʎǵͮڂ́ͽ̿ڂɎʡǵʄ̿ǵ˪͝ڂ΢ɟ̿ɟڂ˪ͽɂʎڂ˪́̿ɟڂΞɟ̿ͮʡɂǵˍˍΰڂɿ́ɂͽ͝ɟɎ ʡ˱ͮ͝ɟǵɎڂ́ɿڂʎ́̿ʡφ́˱ͮǵˍˍΰձڂƗʎʡ͝ڂ˪ʡʄʎͮڂ͝ɟɟ˪ڂˍʡ˅ɟڂǵڂ˪ʡ˱́̿ڂɎɟͮǵʡˍհڂȻͽͮڂʡͮڂ͝ʡʄ˱ʡɿʡɟ͝ ǵ˱ڂʡ˪̵́̿ͮǵ˱ͮڂɎʡɿɿɟ̿ɟ˱ɂɟձڂգ@ʡʄڂ̵ʡɂͮͽ̿ɟڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄդڂՌڂͮʎɟڂͮ̿ǵɎʡͮʡ́˱ǵˍ ΢ǵΰڂˍȻɟ̿ͮ́ڂɎɟ͝ɂ̿ʡȻɟɎڂʡͮڂՌڂʎǵ͝ڂʡͮ͝ڂɿ́ɂͽ͝ڂ́˱ڂͮʡ˪ɟڂ˪́Ξʡ˱ʄڂɿ́̿΢ǵ̿Ɏձڂľͽ̿ ɟΞɟ˱ͮڂɿˍ́΢ڂɎʡǵʄ̿ǵ˪ڂɿ́ɂͽ͝ɟɎڂ́˱ڂɎɟͮɟɂͮʡ˱ʄڂ͝ΰͮ͝ɟ˪͝հڂȻ́ͽ˱Ɏǵ̿ʡɟ͝հڂǵ˱Ɏ ̿ɟˍǵͮʡ́˱͝ڂȻɟͮ΢ɟɟ˱ڂͮʎɟ˪ڂՈڂʎɟ˱ɂɟڂͮʎɟڂɎʡɿɿɟ̿ɟ˱ɂɟձ


ԇԆձڂĩ́ͮɟ͝ڂ́˱ڂ^Ξɟ˱ͮڂƉͮ́̿˪ʡ˱ʄ ԇԆԅ ́̿ڂɟΫǵ˪̵ˍɟհڂʎɟ̿ɟ՟͝ڂǵڂɎʡǵʄ̿ǵ˪ڂ́ɿڂ΢ʎǵͮڂͮʎɟڂɿˍ́΢ڂ́ɿڂɂǵ̿ͮڂͮ́ڂ́̿Ɏɟ̿ڂɂ́ͽˍɎڂˍ́́˅ ˍʡ˅ɟڂ΢ʡͮʎڂȻʡʄڂ̵ʡɂͮͽ̿ɟڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄմ


ԇԆձڂĩ́ͮɟ͝ڂ́˱ڂ^Ξɟ˱ͮڂƉͮ́̿˪ʡ˱ʄ ԇԆԆ Ǔ́ͽڂɂǵ˱ڂ͝ɟɟڂʡͮ՟͝ڂ˪ͽɂʎڂ˪́̿ɟڂˍʡ˱ɟǵ̿ڂǵ˱Ɏڂǵˍ́͝ڂ̿ɟ̵ɟǵͮ͝ڂͮ͝ʡɂ˅ΰڂ˱́ͮɟ͝ڂˍʡ˅ɟڂ ́̿ڂ ձ Äڂɿʡʄͽ̿ɟɎڂʡͮڂ΢ǵ͝ڂʡ˪̵́̿ͮǵ˱ͮڂͮ́ڂ˪ǵ˅ɟڂͮʎʡ͝ڂ͝ʡɎɟڂ˱́ͮɟڂǵͮڂͮʎɟڂɟ˱Ɏڂ́ɿڂͮʎɟڂȻ́́˅ձڂÄ ɎʡɎ˱՟ͮڂ΢ǵ˱ͮڂͮʎʡ͝ڂȻ́́˅ڂͮ́ڂȻɟڂգͮʎɟڂɎɟɿʡ˱ʡͮʡΞɟڂʄͽʡɎɟڂ́˱ڂɟΞɟ˱ͮڂͮ́̿͝˪ʡ˱ʄդհڂ́͝ڂʡͮ՟͝ Ȼɟͮ͝ڂͮ́ڂ˪ɟ˱ͮʡ́˱ڂǵˍˍڂɂǵΞɟǵͮ͝ձ


ԇԆձڂĩ́ͮɟ͝ڂ́˱ڂ^Ξɟ˱ͮڂƉͮ́̿˪ʡ˱ʄ ԇԆԇ Äڂ΢́ͽˍɎڂ̿ɟɂ́˪˪ɟ˱Ɏڂˍ́́˅ʡ˱ʄڂʡ˱ͮ́ڂͮʎɟڂ́̿ʡʄʡ˱ǵˍڂ΢ǵΰڂ́ɿڂȻʡʄڂ̵ʡɂͮͽ̿ɟڂɟΞɟ˱ͮ ͮ́̿͝˪ʡ˱ʄհڂȻɟɂǵͽ͝ɟڂͮʎɟ̿ɟ՟͝ڂ˪ͽɂʎڂͮ́ڂˍɟǵ̿˱ڂɿ̿́˪հڂɟΞɟ˱ڂǵ͝ڂǵڂ́͝ɿͮ΢ǵ̿ɟ ɎɟΞɟˍ̵́ɟ̿ձڂÄ՟ˍˍڂͮ͝ʡɂ˅ڂ΢ʡͮʎڂǵڂɂ́˪Ȼʡ˱ǵͮʡ́˱ڂ́ɿڂȻ́ͮʎڂͮɟɂʎ˱ʡ̻ͽɟ͝մڂ́˱ɟڂɿ́̿ڂʎʡʄʎ ˍɟΞɟˍڂɎʡ͝ɂ́Ξɟ̿ʡ˱ʄڂǵ˱Ɏڂ́˱ɟڂɿ́̿ڂˍ́΢ՈˍɟΞɟˍڂǵ̿ɂʎʡͮɟɂͮͽ̿ɟձ


ԇԆձڂSɟͮǵʡˍ͝ڂǆ́̿ͮʎڂġɟ˱ͮʡ́˱ʡ˱ʄ ԇԆԉ Ɨʎɟ̿ɟڂʎǵΞɟڂȻɟɟ˱ڂ́͝˪ɟڂ͝˪ǵˍˍڂɎɟͮǵʡˍ͝ڂͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅ڂͮʎǵͮڂ˪ʡʄʎͮڂʎǵΞɟ ˪ǵɎɟڂΰ́ͽڂͮʎʡ˱˅ڂǵ˱Ɏڂ΢́˱Ɏɟ̿ڂ΢ʎΰڂͮʎɟΰڂǵ̿ɟڂɎ́˱ɟڂǵڂ̵͝ɟɂʡɿʡɂڂ΢ǵΰձڂƗʎɟΰ ̵̿́ȻǵȻˍΰڂɎ́˱՟ͮڂ˱ɟɟɎڂǵڂɂʎǵ̵ͮɟ̿ڂ́˱ڂͮʎɟʡ̿ڂ́΢˱հڂ́͝ڂÄڂ΢ǵ˱ͮڂͮ́ڂǵɎɎ̿ɟ͝͝ڂ́͝˪ɟڂ́ɿ ͮʎɟ˪ڂʡ˱ڂͮʎʡ͝ڂɂʎǵ̵ͮɟ̿ڂͮ́ڂ˪ǵ˅ɟڂ͝ͽ̿ɟڂͮʎɟ̿ɟڂǵ̿ɟڂ˱́ڂˍ́́͝ɟڂɟ˱Ɏ͝ձ ƣƣÄS͝մڂ́Ȼʽɟɂͮ͝ڂ́̿ڂͮ̿͝ʡ˱ʄ͝ Ä˱ڂ˪ΰڂɟΫǵ˪̵ˍɟ͝հڂÄڂǵˍ΢ǵΰ͝ڂͽ͝ɟɎڂͮ̿͝ʡ˱ʄ͝ڂͮ́ڂ̿ɟ̵̿ɟ͝ɟ˱ͮڂƣƣÄS͝ձڂÄͮ՟͝ڂǵڂɂ́˪˪́˱ ̵̿ǵɂͮʡɂɟڂʡ˱ڂͮʎɟڂSSSڂɂ́˪˪ͽ˱ʡͮΰڂͮ́ڂǵɂͮͽǵˍˍΰڂ˪́ɎɟˍڂÄS͝ڂ΢ʡͮʎڂ́Ȼʽɟɂͮ͝ձڂ@ΰ Ɏ́ʡ˱ʄڂ́͝հڂΰ́ͽڂɂǵ˱ڂˍɟΞɟ̿ǵʄɟڂͮʎɟڂͮΰ̵ɟڂɂʎɟɂ˅ɟ̿ڂǵ˱Ɏڂͮ͝ǵͮʡɂڂǵ˱ǵˍΰ͝ʡ͝ڂͮ́́ˍ͝ڂǵ˱Ɏ ̵̿ɟΞɟ˱ͮڂȻͽʄ͝ձڂ́̿ڂɟΫǵ˪̵ˍɟհڂǵڂƣƣÄSڂȻɟˍ́˱ʄʡ˱ʄڂͮ́ڂǵڂɂǵ̿ͮڂɂ́ͽˍɎڂȻɟ ̿ɟ̵̿ɟ͝ɟ˱ͮɟɎڂ΢ʡͮʎڂǵڂ ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂǵڂͮ̿͝ʡ˱ʄձڂľ˱ڂ̵ͮ́ڂ́ɿڂͮʎǵͮհڂǵ˱ڂ́Ȼʽɟɂͮ ʎǵ͝ڂ˪́̿ɟڂɿˍɟΫʡȻʡˍʡͮΰڂɂ́˪̵ǵ̿ɟɎڂͮ́ڂǵڂ͝ɂǵˍǵ̿ڂͮΰ̵ɟձ ǆɟ՟̿ɟڂǵɂͮͽǵˍˍΰڂͽ͝ʡ˱ʄڂƣƣÄSڂ́Ȼʽɟɂͮ͝ڂʡ˱ڂ́ͽ̿ڂ̵̿́ʽɟɂͮ͝հڂȻͽͮڂ͝ʡ˱ɂɟڂÄڂɎʡɎ˱՟ͮڂɿʡ˱Ɏ ͮʎɟ˪ڂͮ́ڂǵɎɎڂΞǵˍͽɟڂʡ˱ڂͮʎɟڂͮ͝ǵ˱Ɏǵˍ́˱ɟڂɟΫǵ˪̵ˍɟ͝ڂʡ˱ڂͮʎʡ͝ڂȻ́́˅հڂÄڂ̵́ͮɟɎڂɿ́̿ ͮ̿͝ʡ˱ʄ͝ձ ĩǵ˪ʡ˱ʄڂʄʄ̿ɟʄǵͮɟڂż́́ͮ͝ Ǔ́ͽڂ̵̿́ȻǵȻˍΰڂ˱́ͮʡɂɟɎڂͮʎǵͮڂÄڂǵˍ΢ǵΰ͝ڂ͝ͽɿɿʡΫɟɎڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮڂɂˍǵ͝͝ɟ͝ ͮʎ̿́ͽʄʎ́ͽͮڂͮʎʡ͝ڂȻ́́˅մڂ հڂ հڂɟͮɂձ Äڂͽ͝ͽǵˍˍΰڂ͝ͽɿɿʡΫڂ˪ΰڂɂˍǵ͝͝ɟ͝ڂ΢ʎɟ˱ڂͮʎɟ̿ɟ՟͝ڂǵڂˍʡ˅ɟˍΰڂɂʎǵ˱ɂɟڂ́ɿڂ˱ǵ˪ɟڂɂ́ˍˍʡ͝ʡ́˱͝ձ ^Ξɟ˱ڂͮʎ́ͽʄʎڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ˱Ɏڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂˍʡΞɟڂʡ˱ڂ͝ɟ̵ǵ̿ǵͮɟ ˱ǵ˪ɟ̵͝ǵɂɟ͝հڂÄڂɿʡ˱Ɏڂͮʎǵͮڂ͝ʎǵ̿ʡ˱ʄڂͮʎɟڂ͝ǵ˪ɟڂ˱ǵ˪ɟڂԲɟձʄձڂ ԳڂǵɎɎ͝ ͽ˱˱ɟɂɟ͝͝ǵ̿ΰڂɂ́ʄ˱ʡͮʡΞɟڂ́Ξɟ̿ʎɟǵɎڂ΢ʎɟ˱ڂ̵̿́ʄ̿ǵ˪˪ʡ˱ʄհڂɟΞɟ˱ڂ΢ʎɟ˱ڂͽ͝ʡ˱ʄڂǵ˱ ÄS^ڂǵ˱Ɏڂǵͽͮ́Ոʡ˪̵́̿ͮ͝ձڂƗʎʡ͝ڂ̵̿́Ȼˍɟ˪ڂʡ͝ڂ́˱ˍΰڂǵ˪̵ˍʡɿʡɟɎڂ΢ʡͮʎʡ˱ڂͮʎɟڂɂ́˱ͮɟΫͮڂ́ɿ ǵڂȻ́́˅ձ


ԇԆձڂSɟͮǵʡˍ͝ڂǆ́̿ͮʎڂġɟ˱ͮʡ́˱ʡ˱ʄ ԇԆԊ ÄڂɎɟˍʡȻɟ̿ǵͮɟˍΰڂɂʎ́͝ɟڂͮ́ڂ͝ͽɿɿʡΫڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂʡ˱ͮ͝ɟǵɎڂ́ɿڂ̵̿́ʽɟɂͮʡ́˱͝ Ȼɟɂǵͽ͝ɟڂ́ɿڂͮʎɟڂɟΫ̵ɟɂͮǵͮʡ́˱͝ڂ́ɿڂͮʎɟڂĖǵ̿ǵΞɟˍڂǵͽɎʡɟ˱ɂɟմڂ˪́ͮ͝ڂĖǵ̿ǵΞɟˍ ɎɟΞɟˍ̵́ɟ̿͝ڂǵ̿ɟڂͽ͝ɟɎڂͮ́ڂ˱ǵ˪ʡ˱ʄڂͮʎɟʡ̿ڂԲ̿ɟǵɎԳڂ˪́Ɏɟˍ͝ڂ΢ʡͮʎ́ͽͮڂ͝ͽɿɿʡΫհڂǵ˱ɎڂÄ ΢ǵ˱ͮɟɎڂͮ́ڂ˪ʡ̿̿́̿ڂͮʎǵͮձ Äɿڂΰ́ͽ՟̿ɟڂͮ͝ǵ̿ͮʡ˱ʄڂǵڂ˱ɟ΢ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̵̿́ʽɟɂͮڂͮʎ́ͽʄʎհڂ˪ΰڂǵɎΞʡɂɟڂ΢́ͽˍɎ Ȼɟڂͮ́ڂ͝ͽɿɿʡΫڂ̵̿́ʽɟɂͮʡ́˱͝ڂǵ˱Ɏڂ˱́ͮڂͮʎɟڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮձڂƉ́ڂ ڂ΢́ͽˍɎڂȻɟڂͮʎɟ ǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮհڂǵ˱Ɏڂ ڂɂ́ͽˍɎڂȻɟڂǵڂ˱ǵ˪ɟڂɿ́̿ڂͮʎɟڂ̵̿́ʽɟɂͮʡ́˱ձ ʄʄ̿ɟʄǵͮɟڂŴǵ̿ͮʡǵˍ͝ Ɨʎʡ͝ڂ΢ǵ͝ڂǵˍ̿ɟǵɎΰڂȻ̿ʡɟɿˍΰڂ˪ɟ˱ͮʡ́˱ɟɎڂʡ˱ڂͮʎɟڂɂʎǵ̵ͮɟ̿ڂ́˱ڂǵʄʄ̿ɟʄǵͮɟڂɟ˱ͮʡͮʡɟ͝ڂՌ ǵձ˅ձǵձڂ̵ǵ̿ͮʡǵˍ͝ڂՌڂǵ͝ڂ΢ɟˍˍձڂÄ˱ڂ́̿Ɏɟ̿ڂͮ́ڂǵΞ́ʡɎڂɂ́˱ɿͽ͝ʡ́˱ڂȻɟͮ΢ɟɟ˱ڂͮʎɟ ͮ̿͝ͽɂͮͽ̿ǵˍڂ̵ǵͮͮɟ̿˱ڂ́ɿڂ̵͝ˍʡͮͮʡ˱ʄڂǵʄʄ̿ɟʄǵͮɟڂ̿́́ͮ͝ڂʡ˱ͮ́ڂ͝ɟΞɟ̿ǵˍڂɂˍǵ͝͝ɟ͝ڂǵ˱Ɏ SSSڂɟ˱ͮʡͮʡɟ͝հڂ΢ɟ՟ΞɟڂɎɟɂʡɎɟɎڂͮ́ڂ̿ɟ˱ǵ˪ɟڂ ڂͮ́ ڂʡ˱ڂͮʎɟڂˍǵͮɟͮ͝ڂΞɟ̿͝ʡ́˱ڂ́ɿڂ́ͽ̿ڂɟΞɟ˱ͮڂ́͝ͽ̿ɂʡ˱ʄڂ̵ǵɂ˅ǵʄɟձ



---

*Documento convertito da PDF a Markdown con formattazione avanzata*
*Data di conversione: 2025-05-19 15:21:46*
