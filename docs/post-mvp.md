# Post-MVP Backlog

Funkcje i decyzje domenowe świadomie odłożone poza MVP. Nie blokują pierwszej wersji, ale architektura powinna na nie pozwalać.

## Domena

- **Wiele Aktywnych Słoików per Dziecko:** W MVP jedno Dziecko ma co najwyżej jeden Aktywny Słoik. Gdy ta reguła zostanie zniesiona, Przyznanie / Kara / Cofnięcie będą wymagały wskazania konkretnego Słoika — zmiana dotknie zarówno API, jak i UI (dodatkowy selektor w panelu Rodzica).
- **Wiele Gospodarstw per Rodzic:** W MVP jeden Rodzic należy do jednego Gospodarstwa. Architektura relacji musi na to pozwalać (klucz łączący, nie FK 1:1).
- **Biblioteka Nagród:** Osobna kolekcja Nagród na poziomie Gospodarstwa, z której Rodzic wybiera przy tworzeniu Słoika zamiast wpisywać za każdym razem od nowa.
- **AI Integration dla Nagród:** Możliwość wklejenia linku do produktu — AI automatycznie pobiera nazwę i zdjęcie Nagrody.
- **Misja (sekwencja Słoików):** Nadrzędny byt grupujący kilka Słoików w jeden cel długoterminowy.

## Wielodzietność

- **Fokus przy wielu Dzieciach:** Wyświetlacz przełącza Fokus na Dziecko które właśnie otrzymało/straciło Punkty i zostaje tam. Rodzic może też przestawić ręcznie. Logika trywialna przy jednym Dziecku (MVP), nietrywialnie do UX przy większej liczbie.

## Konfiguracja domeny

- **Konfigurowalne Progi:** Rodzic ustawia dowolny Próg przy tworzeniu Słoika. Wymaga walidacji po stronie frontendu Wyświetlacza — liczba Cukierków musi się fizycznie zmieścić w słoiku (ograniczenie Matter.js).
- **Konfigurowalne ilości Przyznania:** Rodzic definiuje własny zestaw przycisków (zamiast stałych 1 / 3 / 5). Wymaga odpowiedzi na pytanie: ile opcji, jakie limity?

## UI / UX

- **Upload zdjęcia Nagrody przez QR kod:** Rodzic skanuje tymczasowy QR w panelu administracyjnym telefonem i wgrywa zdjęcie bezpośrednio z galerii. W MVP wystarczy standardowy upload pliku z komputera.
- **Przycisk Cofnij z odliczaniem:** Obrys przycisku "kurczy się" w kierunku przeciwnym do ruchu wskazówek zegara przez 30 sekund, wizualizując pozostały czas na Cofnięcie Przyznania.
- **Real-time blokada przycisku Kara:** Mercure pushuje stan okna Undo do wszystkich podłączonych Rodziców — przycisk Kary wyszarza się proaktywnie na telefonie Taty gdy Mama właśnie przyznała Punkty, bez potrzeby klikania i czekania na błąd API.

## Infrastruktura / Integracje

- **Migracja storage do Amazon S3:** Flysystem abstrahuje tę zmianę — kod aplikacji nie wymaga modyfikacji.

---
Ostatnia aktualizacja: 2026-05-15
