# Candy Jar

System motywacyjny dla dzieci — rodzic przyznaje punkty za zachowanie, dziecko obserwuje wypełniający się słoik z cukierkami na Wyświetlaczu i zbiera nagrodę po osiągnięciu celu.

## Language

### Aktorzy

**Rodzic** (Parent):
Dorosły użytkownik systemu z własnym kontem, który przyznaje punkty dzieciom. Termin obejmuje każdego opiekuna (rodzica, dziadka, ciocię).
_Unikaj_: Parent, Opiekun, User (w rozmowie domenowej)

**Dziecko** (Child):
Profil beneficjenta punktów, powiązany z Gospodarstwem.
_Unikaj_: User, Gracz

**Gospodarstwo** (Household):
Jednostka organizacyjna grupująca Dzieci i Rodziców. Tworzone ręcznie przy pierwszym logowaniu. W MVP jeden Rodzic należy do jednego Gospodarstwa — obsługa wielu Gospodarstw per Rodzic jest odłożona, ale architektura musi na to pozwalać. Nazwa Gospodarstwa nie jest wyświetlana dopóki nie ma potrzeby rozróżnienia.
_Unikaj_: Rodzina, Konto

**Zaproszenie** (Invitation):
Jednorazowy token umożliwiający nowemu Rodzicowi dołączenie do Gospodarstwa. Generowany przez dowolnego Rodzica już należącego do Gospodarstwa. Wygasa po 72 godzinach lub natychmiast po pierwszym użyciu — cokolwiek nastąpi pierwsze. Po wygaśnięciu lub użyciu nie może być ponownie aktywowany.
_Unikaj_: Link, Token

### Rdzeń domeny

**Słoik** (Jar):
Aktywna instancja zbierania punktów przez Dziecko — ma próg, nagrodę i zbiór Punktów.
_Unikaj_: Misja (na tym etapie), Przebieg, Runda

**Próg** (Threshold):
Cel punktowy Słoika. W MVP stała wartość ze zbioru {10, 25, 50, 100} — wybierana przy tworzeniu Słoika.
_Unikaj_: Cel, Limit, Maksimum

**Nagroda** (Reward):
Konkretna rzecz przypisana do Słoika — tworzona razem z nim i żyjąca wyłącznie w jego kontekście. Nazwa obowiązkowa, zdjęcie opcjonalne. Dziecko widzi ją na Wyświetlaczu przez cały czas trwania Słoika.
_Unikaj_: Cel, Prize

**Punkt** (Point):
Pojedynczy rekord w historii Słoika — przypisany do Rodzica, z datą i opcjonalnym opisem.
_Unikaj_: Cukierek (Cukierek to reprezentacja wizualna Punktu, nie byt domenowy)

**Cukierek** (Candy):
Wizualna reprezentacja Punktu na Wyświetlaczu — kółko z inicjałem Rodzica. Nie jest bytem domenowym.
_Unikaj_: Punkt (gdy mowa o wizualizacji)

**Inicjał** (Initial):
Jednoliterowy identyfikator Rodzica wytłoczony na jego Cukierkach. Zamrażany dla aktywnego Słoika przy pierwszym Punkcie danego Rodzica — przechowywany w mappingu `ParentId → Initial` na Słoiku, nie na Punkcie. Backend wylicza Inicjał z tego mappingu i dołącza go do payloadu Mercure wysyłanego do Wyświetlacza — Punkt nie przechowuje Inicjału w bazie danych.
_Unikaj_: Avatar, Symbol

### Akcje i zdarzenia

**Przyznanie** (Award):
Encja reprezentująca jednorazową akcję dodania N Punktów przez Rodzica. Grupuje Punkty dla potrzeb Cofnięcia. Posiada quantity z ustalonego zbioru {1, 3, 5}, opcjonalny opis i znacznik czasu.
_Unikaj_: Dodanie, Plus

**Cofnięcie** (Undo):
Usunięcie ostatniego Przyznania bieżącego Rodzica — cofa wszystkie Punkty z tej partii. Dostępne przez 30 sekund od Przyznania, po czym przycisk znika. Scoped do Rodzica: każdy może cofnąć tylko swoje ostatnie Przyznanie. Gdy aktywne — blokuje Karę.
_Unikaj_: Anulowanie, Minus

**Kara** (Penalty):
Encja reprezentująca jednorazowe usunięcie N Punktów z góry stosu — globalnie, niezależnie od właściciela. Rodzic podaje liczbę. Zablokowana po stronie serwera gdy jakiekolwiek Przyznanie w tym Słoiku jest w oknie 30 sekund — backend odrzuca żądanie z komunikatem błędu, niezależnie od tego z którego urządzenia pochodzi. Animacja: ręka sięga z góry słoika.
_Unikaj_: Minus, Cofnięcie

### Stany Słoika

**Nieaktywny** (Inactive):
Słoik który nie przyjmuje Punktów — albo nigdy nierozpoczęty, albo zastąpiony innym Aktywnym Słoikiem. Może zawierać Punkty z poprzedniego okresu aktywności. Rodzic może go w dowolnym momencie reaktywować.

**Aktywny** (Active):
Słoik przyjmuje Punkty i jest widoczny na Wyświetlaczu. Aktywacja dowolnego Słoika przenosi dotychczasowy Aktywny w stan Nieaktywny. W MVP tylko jeden Słoik per Dziecko może być Aktywny jednocześnie.

**Ukończony** (Completed):
Słoik osiągnął Próg. Pozostaje na liście jako trofeum — nie można dodawać Punktów.

**Usunięty** (Deleted):
Soft delete — znika ze wszystkich widoków. Nie można przywrócić. Wymaga ostrzeżenia jeśli Słoik ma Punkty.

### Wyświetlacz

**Sesja Wyświetlacza** (Display Session):
Trwałe sparowanie Wyświetlacza z Gospodarstwem przez QR kod. Aktywna do ręcznego wylogowania przez Rodzica. Wyświetlacz to dowolne urządzenie ekranowe (telewizor, tablet, komputer) dostępne pod `/display`.
_Unikaj_: Sesja TV

**Fokus** (Display Focus):
Dziecko aktualnie wyświetlane na Wyświetlaczu. Pozostaje na ostatnim Dziecku które otrzymało lub straciło Punkty — nie wraca automatycznie. Rodzic może przełączyć ręcznie z aplikacji. W MVP jedno Dziecko per Gospodarstwo — Fokus jest trywialny.

## Relationships

- Jedno **Gospodarstwo** ma wielu **Rodziców** i wiele **Dzieci**
- **Rodzic** dołącza do **Gospodarstwa** przez **Zaproszenie**
- Jedno **Dziecko** ma jeden **Aktywny** **Słoik** w danym momencie
- Jeden **Słoik** ma dokładnie jeden **Próg** i dokładnie jedną **Nagrodę**
- Jeden **Słoik** zawiera wiele **Punktów** (Audit Log)
- Każdy **Punkt** jest przypisany do dokładnie jednego **Rodzica**
- Każdy **Rodzic** ma jeden **Inicjał** zamrożony per **Słoik** (lazy — zapisywany przy pierwszym Punkcie Rodzica w danym Słoiku)

## Example dialogue

> **Dev:** "Czy gdy Rodzic dodaje 3 Punkty naraz, to tworzymy 3 rekordy w bazie?"
> **Domain expert:** "Tak — każdy Punkt to osobny rekord w Audit Logu. Batch to tylko optymalizacja transportu przez Mercure, nie operacja domenowa."

> **Dev:** "Co się dzieje ze Słoikiem po osiągnięciu Progu?"
> **Domain expert:** "Przechodzi w stan Ukończony — zostaje na liście jako trofeum. Rodzic tworzy lub aktywuje kolejny Słoik niezależnie."

> **Dev:** "Czy Punkt przechowuje Inicjał w bazie?"
> **Domain expert:** "Nie. Inicjał żyje na Słoiku jako mapping ParentId → Initial. Backend wylicza go w momencie wysyłania eventu przez Mercure i dołącza do payloadu — Wyświetlacz dostaje gotowy Inicjał, nie pyta o niego osobno."

## Flagged ambiguities

- "Misja" pojawia się w `docs/design.md` jako synonim Słoika — **rozstrzygnięto**: na obecnym etapie Misja nie istnieje jako osobny byt. Słoik jest jedynym agregatem celu. Architektura pozostawia drzwiczki do wprowadzenia Misji (sekwencji Słoików) w przyszłej iteracji.
- "Cukierek" używany był zarówno jako byt domenowy, jak i wizualny — **rozstrzygnięto**: Cukierek to wyłącznie warstwa prezentacji. Domenowo istnieje tylko Punkt.
- Wiele Aktywnych Słoików jednocześnie — **odłożone poza MVP**: w MVP jedno Dziecko ma co najwyżej jeden Aktywny Słoik. W przyszłości możliwe wiele Aktywnych jednocześnie — wtedy Przyznanie, Kara i Cofnięcie będą wymagały wskazania konkretnego Słoika. Szczegóły w `docs/post-mvp.md`.
