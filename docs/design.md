# Candy Jar — Design Document

> Dokument łączy spec funkcjonalny, decyzje architektoniczne i log Q&A. Nie jest formalnym PRD.
> Kanoniczne definicje terminów domenowych → `docs/context.md`. Funkcje odłożone poza MVP → `docs/post-mvp.md`.

## 1. Cel projektu

System motywacyjny dla dzieci — rodzic przyznaje punkty za zachowanie, dziecko obserwuje wypełniający się słoik z cukierkami i zbiera nagrodę po osiągnięciu celu.

### Cele techniczne:
- **PHP 8.4**: Wykorzystanie najnowszych ficzerów (np. property hooks, asymmetric visibility).
- **Symfony 7.4**: Wykorzystanie najnowszych komponentów i standardów frameworka.
- **Architektura**: Elementy DDD (Value Objects, Domain Events, CQRS), wzorce projektowe (Strategy, Observer, Factory).
- **Jakość kodu**: TDD (Unit/Integration Tests), Behat (testy behawioralne).

## 2. Założenia funkcjonalne

### Zarządzanie punktami (Interfejs Rodzica)
- **Web App**: Dostęp przez telefon/komputer (panel administracyjny).
- **Historia**: Pełny log operacji (kto, kiedy i za co dodał/odjął punkty).
- **Bezpieczeństwo**: Prosty system logowania (docelowo zabezpieczenie przed dziećmi).

### Wizualizacja (Interfejs Dziecka - Wyświetlacz)
- **Widok Wyświetlacza**: Dedykowany widok pod URL `candyjar.pl/display` — pełnoekranowy, bez nawigacji, zaprojektowany pod telewizor, tablet lub dowolny ekran dziecka.
- **Parowanie**: Wyświetlacz pokazuje QR Code z unikalnym, losowym UID. Zalogowany Rodzic skanuje kod, co autoryzuje Sesję Wyświetlacza.
- **Grafika i Fizyka**: Wizualizacja słoika z wykorzystaniem silnika fizycznego (np. Matter.js), gdzie punkty (cukierki) wpadają do środka z realną fizyką.

### System Nagród
- **Nagroda**: Konkretna rzecz przypisana do Słoika — nazwa obowiązkowa, zdjęcie opcjonalne (upload z komputera, skalowane do WebP przez backend). Dziecko widzi ją na Wyświetlaczu przez cały czas trwania Słoika. Rozszerzenia nagrody (biblioteka, AI-import) — patrz `docs/post-mvp.md`.

## 3. Architektura Systemu

### Backend (API)
- **Framework**: Symfony 7.4.
- **Baza danych**: PostgreSQL (z naciskiem na historię zmian).
- **Realtime**: Mercure (wbudowany we FrankenPHP — do natychmiastowego powiadamiania Wyświetlacza o nowym Punkcie).

### Frontend (Two-App Architecture)
- **Admin Panel (Parent):** Zbudowany w Vue 3 (Composition API). Zawiera logikę biznesową, formularze i zaawansowane narzędzia (np. `cropper.js` do przygotowania zdjęcia nagrody po stronie klienta).
- **Wyświetlacz (Dziecko):** Ultralekki frontend w Vanilla JS. Zoptymalizowany pod silnik Matter.js, skupiony wyłącznie na wydajności renderowania i fizyce na docelowym urządzeniu.

## 4. Przepływ danych (The Flow)

### A. Backend (Symfony 7.4 + FrankenPHP)
To „serce” i „mózg” systemu. Tu mieszka baza danych i logika (ile punktów ma dziecko, jakie są cele). Gdy rodzic klika na telefonie „Dodaj punkt”, Symfony zapisuje to w bazie i wysyła sygnał przez **Mercure** (który jest wbudowany we FrankenPHP).

### B. Transport (Realtime via Mercure)
Mercure pełni rolę „listonosza”. Dzięki niemu nie trzeba odświeżać strony na Wyświetlaczu. Mercure pcha informację do Wyświetlacza w czasie rzeczywistym. 
**Format wiadomości:** Aby zoptymalizować ruch, dane przesyłane są jako tablica obiektów (batch), co pozwala na animację wielu cukierków przy jednym zdarzeniu sieciowym:
```json
{ 
  "event": "POINTS_ADDED", 
  "payload": [
    { "id": "uuid-1", "initial": "G", "color": "strawberry-red" },
    { "id": "uuid-2", "initial": "G", "color": "lime-green" }
  ] 
}
```
Każdy punkt ma swoje unikalne ID zgodne z bazą danych, co umożliwia precyzyjne zarządzanie obiektami w Matter.js (np. usuwanie konkretnego cukierka).

### C. Frontend (Split Strategy)
- **Panel Rodzica:** Odpowiada za przygotowanie danych (w tym cropowanie zdjęć nagród w przeglądarce). Wysyła gotowe dane do API.
- **Wyświetlacz:** Stale „słucha” kanału Mercure'a. W momencie otrzymania sygnału, uruchamia silnik **Matter.js**, który tworzy nowy obiekt (Cukierek) i symuluje jego upadek. Dzięki separacji od panelu admina, Wyświetlacz nie jest obciążony zbędnym kodem UI.

## 5. Plan Rozwoju (Iteracje)
1. **Iteracja 1 (MVP)**: Prosty backend w Symfony + dodawanie punktów + statyczny widok słoika dla jednego dziecka.
2. **Iteracja 2 (Realtime & Physics)**: Wdrożenie Matter.js i synchronizacja w czasie rzeczywistym.
3. **Iteracja 3 (Auth & Pairing)**: System logowania i parowania przez QR.
4. **Iteracja 4 (Multi-child & AI)**: Obsługa wielu profilów i inteligentne dodawanie nagród.

## 6. Pytania i Odpowiedzi (Q&A)

### A. Stack Techniczny i Infrastruktura

**P: Jaką technologię wybieramy do obsługi synchronizacji w czasie rzeczywistym?**
O: Backend zostanie zbudowany w Symfony 7.4 (PHP 8.4), natomiast frontend będzie oparty na Vue 3 (Composition API). Do przesyłania powiadomień wykorzystamy Mercure (wbudowany we FrankenPHP), co zapewni natychmiastową reakcję Wyświetlacza na akcje z telefonu.

**P: Gdzie będzie hostowana aplikacja?**
O: Aplikacja zostanie wdrożona na posiadanym przez użytkownika serwerze VPS. Do testów wykorzystamy jedną z istniejących domen, co umożliwi bezpieczną komunikację (SSL) i łatwy dostęp dla parowanych urządzeń.

**P: Jakiego środowiska deweloperskiego będziemy używać?**
O: Postawimy na Docker z FrankenPHP. To nowoczesne podejście wspierające Worker Mode i natywne Mercure, co upraszcza infrastrukturę i przyspiesza działanie aplikacji.

**P: Jak planujemy wykorzystać najnowsze ficzery PHP 8.4?**
O: W encjach domeny (np. `Jar`, `Point`) zastosujemy **Property Hooks** do automatycznego wyliczania wartości (np. `progressPercentage`, `isCompleted`) oraz **Asymmetric Visibility** (`public private(set)`), co pozwoli na czystą enkapsulację bez zbędnego boilerplate'u (getterów/setterów).

**P: Gdzie będą przechowywane zdjęcia nagród?**
O: Pliki graficzne trafią lokalnie na serwer VPS, ale operacje na nich będą realizowane przez interfejs Flysystem. Dzięki tej abstrakcji w przyszłości będziemy mogli przełączyć się na Amazon S3 bez zmiany kodu.

**P: Jak dokładnie przebiega proces wgrywania zdjęcia nagrody?**
O: W MVP — bezpośredni upload pliku z komputera. Backend (Symfony + Imagine) automatycznie skaluje i optymalizuje zdjęcia do formatu WebP, dopasowując je do ramki prezentowanej na Wyświetlaczu. Upload przez tymczasowy QR kod (skanowanie telefonem) jest odłożony poza MVP — szczegóły w `docs/post-mvp.md`.

### B. Domena i Logika Projektu

**P: Czy system ma wspierać więcej niż jedno dziecko?**
O: Pierwsza wersja (MVP) jest dla jednego dziecka, ale architektura bazy danych (relacje Gospodarstwo -> Dzieci -> Słoiki) będzie od razu gotowa na obsługę wielu profilów.

**P: Jak dokładnie definiujemy strukturę “Gospodarstwa” (Household) i dostęp Rodziców?**
O: Stosujemy model, w którym każde Gospodarstwo grupuje Dzieci i ich Słoiki. Rodzice (Mama, Tata, Babcia) mają własne konta, co pozwala na przypisanie im unikalnych inicjałów. W MVP jeden Rodzic należy do jednego Gospodarstwa — obsługa wielu Gospodarstw per Rodzic jest odłożona na późniejszy etap.

**P: Czy system wspiera wielu Rodziców i jak ich rozróżnić?**
O: Tak — wielu Rodziców w jednym Gospodarstwie to część MVP. Każdy Rodzic otrzyma unikalny inicjał (np. “G”, “M”), który będzie wytłoczony na jego cukierkach w słoiku, co pozwoli dziecku rozpoznać darczyńcę. Nowy Rodzic dołącza do Gospodarstwa przez Zaproszenie.

**P: Czy Rodzic może zmienić swój inicjał w trakcie trwania słoika?**
O: Zmiana inicjału w profilu jest możliwa w dowolnym momencie. Inicjał jest zamrażany lazily — przy pierwszym Punkcie danego Rodzica w danym Słoiku. Od tego momentu wszystkie jego cukierki w tym Słoiku mają ten inicjał. Zmiana inicjału w profilu wejdzie w życie dopiero przy pierwszym Punkcie w nowym Słoiku. Rodzic jest o tym informowany w panelu administracyjnym.

**P: Jak będą przechowywane dane o punktach?**
O: Stosujemy podejście oparte na historii (Audit Log). Każdy punkt to osobny rekord w bazie z datą i opcjonalnym opisem, co gwarantuje pełną przejrzystość.

**P: Jak wygląda cykl życia słoika po osiągnięciu celu?**
O: Słoik przechodzi w stan Ukończony i pozostaje widoczny na liście jako trofeum — nie można do niego dodawać punktów. Rodzic niezależnie tworzy lub aktywuje kolejny Słoik. Słoik może mieć cztery stany: Nieaktywny, Aktywny (jeden na raz per Dziecko), Ukończony, Usunięty (soft delete).

**P: Jakie progi punktowe będą dostępne w słoikach?**
O: Wybieramy sztywne progi: 10, 25, 50 lub 100 punktów. Ułatwia to planowanie wysiłku i optymalizację wizualną słoika.

**P: Czy dopuszczamy ujemne punkty (kary) i jak technicznie wybierany jest cukierek do usunięcia?**
O: Tak. System rozróżnia dwie akcje:
1. **Cofnij (Undo)**: Służy do poprawy błędu — cofa całe ostatnie Przyznanie bieżącego Rodzica (wszystkie punkty z tej partii). Dostępne przez 30 sekund od Przyznania, potem przycisk znika. Każdy Rodzic cofa tylko swoje ostatnie Przyznanie.
2. **Kara (Penalty)**: Służy do dyscyplinowania — Rodzic podaje liczbę punktów do usunięcia. Usuwa N ostatnich punktów ze szczytu słoika globalnie, niezależnie od właściciela. Zablokowana gdy aktywne jest okno Cofnięcia (komunikat: "Poczekaj — właśnie przyznano punkty").

### C. Interfejs i Wizualizacja

**P: W jakim stylu wizualnym idziemy?**
O: Styl Modern Playful. Szklany słoik (Glassmorphism) zaprojektowany z myślą o wyświetlaniu na telewizorze (styl Samsung The Frame), połączony z soczystymi, kolorowymi landrynkami i dynamiczną fizyką.

**P: Jak technicznie rozwiążemy generowanie inicjałów na cukierkach?**
O: Wykorzystamy **Multi-pass Rendering na Offscreen Canvas**. 
1. Przygotujemy zestaw 5-8 bazowych, gładkich grafik landrynek (Assety PNG/WebP). 
2. W momencie tworzenia nowego Cukierka, frontend Wyświetlacza generuje dynamiczną teksturę: nakłada na bazę warstwę tekstu (Inicjał) z filtrami symulującymi wytłoczenie (cienie wewnętrzne, lekkie przesunięcie, modyfikacja jasności). 
3. Gotowy "obraz" jest cache'owany jako tekstura dla Matter.js. Pozwala to na unikalność wizualną przy minimalnym obciążeniu sieci.

**P: Jak „cukierki” mają wpadać do słoika?**
O: Za pomocą silnika fizycznego Matter.js. Cukierki reagują na siebie, odbijają się i układają w stos, tworząc realistyczne wrażenie wypełniania naczynia.

**P: Jaką geometrię fizyczną stosujemy dla cukierków?**
O: Dla zapewnienia maksymalnej płynności (60 FPS) na docelowych urządzeniach, wszystkie Cukierki fizycznie są **kołami (circles)**. Wizualna różnorodność (kształty landrynek, elipsy) jest uzyskiwana poprzez nakładanie tekstur (sprite'ów) na okrągłe ciała fizyczne. Dodatkowo stosujemy mechanizm "sleeping", aby obiekty w spoczynku nie obciążały procesora.

**P: Jakie dodatkowe elementy informacyjne pojawią się na Wyświetlaczu?**
O: Oprócz słoika zobaczymy licznik numeryczny (np. „15 / 50”) oraz podgląd aktualnie wybranej Nagrody (np. zdjęcie zestawu LEGO).

**P: Czy Wyświetlacz oferuje jakąś interakcję?**
O: Nie, na tym etapie Wyświetlacz to pasywne „lustro”. Całe sterowanie odbywa się przez telefon Rodzica.

**P: Jak dokładnie działa parowanie Wyświetlacza z Gospodarstwem?**
O: Wyświetlacz pokazuje kod QR z losowym UID. Rodzic skanuje go telefonem, co tworzy Sesję Wyświetlacza powiązaną z Gospodarstwem. Sesja jest trwała do momentu ręcznego wylogowania przez Rodzica. Wyświetlacz subskrybuje kanał Mercure Gospodarstwa i automatycznie przełącza Fokus na Dziecko, którego Punkty właśnie się zmieniły. Rodzic może też ręcznie przełączyć Fokus z aplikacji.

**P: Jak Wyświetlacz pobiera stan słoika po uruchomieniu i czy “pamięta” poprzedni stan?**
O: Wyświetlacz wykorzystuje LocalStorage do zapamiętania ostatniego znanego stanu Słoika. Przy uruchomieniu najpierw wyświetla zapamiętany stan, a następnie pobiera aktualny stan z API. Jeśli występuje różnica (delta), frontend uruchamia animację “nadrabiania”, wrzucając brakujące Cukierki do słoika. System stosuje **adaptacyjne tempo (Fast-forward sync)**: przy małych różnicach (1-5) animacja jest celebrowana, przy większych tempo wrzucania jest automatycznie przyspieszane, aby synchronizacja nie trwała dłużej niż kilka sekund.

### D. Metodyka i Jakość

**P: Jaką przyjmujemy metodologię pracy nad kodem?**
O: Inside-out TDD. Zaczynamy od testów jednostkowych logiki domeny, a potem obudowujemy to infrastrukturą Symfony.

**P: Jaki jest priorytet: jakość grafiki czy płynność?**
O: Płynność (FPS) jest kluczowa. Zanim zaczniemy pisać BE, wykonamy POC wydajnościowy Matter.js na docelowym telewizorze, aby dobrać odpowiednie parametry fizyki.

## 7. Podsumowanie ustaleń (Shared Understanding)

- **Technologia**: Symfony 7.4, PHP 8.4, FrankenPHP (Realtime via Mercure).
- **Domena**: Słoik z cukierkami (landrynki z inicjałami Rodziców), progi (10, 25, 50, 100), Przyznanie (batch punktów), Cofnięcie (30s) i Kara z animacją „ręki”.
- **Wizualizacja**: Styl Modern Playful, fizyka Matter.js, widok Mirror na Wyświetlaczu.
- **Metodyka**: Inside-out TDD, poprzedzone testem wydajności (POC).
