# ParentUser jako nazwa klasy agregatu Rodzica

`Parent` jest słowem kluczowym PHP — nie może być nazwą klasy. Domenowy termin "Rodzic" (Parent) pozostaje niezmieniony w języku wszechobecnym, natomiast klasa agregatu w kodzie nosi nazwę `ParentUser`.

## Rozważane alternatywy

- `ParentAccount` — sugeruje kontekst finansowy, mylące

`ParentUser` najlepiej oddaje intencję: dorosły użytkownik systemu będący rodzicem, bez zmiany ubiquitous language.
