# ADR-004: FrankenPHP w Worker Mode jako runtime

**Status:** Zaakceptowany  
**Data:** 2026-05-18

## Kontekst

Projekt wymaga wbudowanego serwera Mercure do komunikacji real-time. Alternatywy: klasyczny PHP-FPM + osobny serwer Mercure, RoadRunner, Swoole.

## Decyzja

Używamy **FrankenPHP w Worker Mode** jako głównego runtime aplikacji.

FrankenPHP ma wbudowany serwer Mercure (oparty na Caddy), co eliminuje potrzebę osobnego procesu. Worker Mode oznacza, że aplikacja Symfony jest bootowana raz i obsługuje wiele requestów w jednym procesie — analogicznie do Node.js.

## Konsekwencje

**Pozytywne:**
- Mercure dostępny out-of-the-box — brak osobnego serwisu w `compose.yaml`.
- Wyższa wydajność niż PHP-FPM dzięki persystentnemu procesowi (brak kosztu bootu Symfony per request).
- Jeden kontener zamiast dwóch (PHP + Mercure).

**Negatywne:**
- Worker Mode wymaga świadomości współdzielonego stanu między requestami — globalne statyczne właściwości i singletony mogą powodować wycieki stanu. Domenowa logika frameworka-agnostyczna minimalizuje to ryzyko.
- Mniejsza społeczność i dokumentacja niż PHP-FPM — edge-case'i mogą wymagać debugowania na poziomie Caddy.
