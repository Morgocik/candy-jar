# ADR-002: Modularny Monolit z Bounded Contexts

**Status:** Zaakceptowany  
**Data:** 2026-05-18

## Kontekst

Projekt to MVP systemu motywacyjnego dla dzieci. Wymagana jest czytelna architektura, która dobrze prezentuje znajomość DDD i jednocześnie nie narzuca przedwczesnej złożoności mikroserwisów.

## Decyzja

Stosujemy **Modularny Monolit** podzielony na pięć Bounded Contexts: `Identity`, `Household`, `Gaming`, `Display`, `Shared`.

Każdy moduł (`src/[ModuleName]/`) zawiera warstwy: `Domain/`, `Application/`, `Infrastructure/`, `Interface/`. Komunikacja między modułami wyłącznie przez Domain Events (Symfony Messenger) — bezpośrednie importy między modułami są zabronione (poza `Shared`).

## Konsekwencje

**Pozytywne:**
- Pojedynczy deployment, brak narzutu sieciowego między kontekstami.
- Granice modułów wymuszają dyscyplinę — moduł nie może „sięgnąć" do encji innego modułu.
- Łatwa ścieżka migracji do mikroserwisów w przyszłości: każdy moduł ma już własne repozytorium, interfejsy i kontrakty.

**Negatywne:**
- Współdzielona baza danych — moduły nie mogą mieć osobnych schematów w MVP (akceptowalne, przyszłe schematy PostgreSQL rozwiążą to bez zmiany kodu domenowego).
