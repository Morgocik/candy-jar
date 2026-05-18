# ADR-003: Punkt jako niemodyfikowalny rekord Audit Logu

**Status:** Zaakceptowany  
**Data:** 2026-05-18

## Kontekst

Każde zdarzenie punktowe (Przyznanie, Cofnięcie, Kara) musi być możliwe do odtworzenia. Alternatywy: pojedyncze pole `score` na Słoiku (mutowalny stan) lub osobna tabela historii.

## Decyzja

**Każdy Punkt to osobny, niemodyfikowalny rekord** w tabeli `points`. Słoik nie przechowuje sumarycznego wyniku — wynik wyliczany jest zawsze przez agregację (`COUNT`) po stronie zapytania.

Cofnięcie i Kara **nie usuwają** istniejących rekordów — tworzą nowe rekordy z odpowiednim oznaczeniem typu zdarzenia.

## Konsekwencje

**Pozytywne:**
- Pełna historyczność — można odtworzyć stan Słoika w dowolnym momencie.
- Prostota domenowa — agregat `Jar` nigdy nie musi synchronizować mutowanego pola `score`.
- Naturalny fundament pod przyszłe statystyki i raporty.

**Negatywne:**
- Liczba punktów wymaga agregacji przy każdym odczycie — akceptowalne przy oczekiwanym wolumenie (max kilkaset punktów per Słoik). Jeśli zajdzie potrzeba, można wprowadzić dedykowany **Read Model** (osobna projekcja aktualizowana przez Event Handler) bez zmiany logiki domenowej.
