# ADR-001: UUIDv7 jako identyfikatory domenowe i klucze główne

**Status:** Zaakceptowany  
**Data:** 2026-05-18

## Kontekst

System wymaga globalnie unikalnych identyfikatorów dla wszystkich agregatów (Rodzic, Gospodarstwo, Dziecko, Słoik, Punkt itd.). Alternatywy to sekwencyjne `SERIAL`/`BIGSERIAL` PostgreSQL lub UUIDv4.

## Decyzja

Używamy **UUIDv7** dla wszystkich kluczy głównych i identyfikatorów domenowych.

Implementacja: `symfony/uid` (`Symfony\Component\Uid\UuidV7`), opakowany w domenowy Value Object `Shared\Domain\ValueObject\Uuid`.

## Konsekwencje

**Pozytywne:**
- Time-sortable — UUIDv7 zawiera timestamp, więc rekordy posortowane po `id` są naturalnie chronologiczne (ważne dla Audit Logu Punktów).
- Brak zależności od sekwencji bazy — `id` można generować w domenie przed persystencją, co upraszcza testy i logikę agregatów.
- Globalna unikalność bez centralnego rejestru.

**Negatywne:**
- Większy rozmiar klucza niż `BIGINT` (16 bajtów vs 8 bajtów) — akceptowalny dla skali tego projektu.
- Indeksy B-tree na UUID są nieco mniej efektywne niż na `BIGINT` — nieistotne przy przewidywanym wolumenie danych.
