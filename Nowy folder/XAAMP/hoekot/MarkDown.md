# TechCity — Dokument Projektowy (Sklep Elektroniczny)

---

## 1. Nazwa projektu

**TechCity — Sklep Elektroniczny**

Projekt strony internetowej sklepu z elektroniką oferującego:
- Smartfony
- Laptopy
- Komputery
- Akcesoria

Obecna wersja projektu to aplikacja front-endowa oparta na HTML, CSS i JavaScript z nawigacją typu SPA.

---

## 2. Architektura projektu

### Typ aplikacji
✅ **SPA (Single Page Application)**  
Strona działa bez przeładowywania — sekcje są przełączane za pomocą funkcji `showPage()` w JavaScript.

### Model architektoniczny
- Frontend: statyczny (HTML + CSS + JS)
- Logika: po stronie klienta
- Brak backendu (wersja podstawowa)
- Możliwość rozbudowy do:
  - Monolitu PHP + MySQL
  - REST API
  - MVC

---

## 3. Stack technologiczny

### Aktualnie używany:
- HTML5
- CSS3
- JavaScript (Vanilla JS)

### Możliwy rozwój:
- PHP (backend)
- MySQL (baza danych produktów)
- JSON (wymiana danych)
- Node.js (środowisko developerskie)
- Vite (bundler)
- Markdown (dokumentacja)
- marked.js (renderowanie treści opisów)

---

## 4. Logika biznesowa

### Główne założenie
Strona prezentuje ofertę sklepu elektronicznego i umożliwia użytkownikowi przeglądanie kategorii produktów.

### Aktualny przepływ działania

1. Użytkownik klika w link w menu.
2. Funkcja `showPage(pageId)` ukrywa wszystkie sekcje.
3. Wyświetlana jest wybrana sekcja (np. Smartfony, Laptopy).
4. Produkty prezentowane są w formie kart.

### Struktura kategorii

- Strona główna (promocje, kategorie, bestsellery)
- Smartfony
- Laptopy
- Kontakt

---

## 5. Funkcjonalności UX/UI

### Obecne:
- Responsywny układ kart (Flexbox)
- Nowoczesny layout
- Czysta kolorystyka (granat + biel)
- Prosta nawigacja
- Wizualne wyróżnienie ceny

### Możliwe rozszerzenia:
- Koszyk zakupowy
- System filtrowania cen
- Wyszukiwarka produktów
- System logowania użytkownika
- Panel administratora
- Dynamiczne pobieranie produktów z bazy
- Tryb ciemny
- Animacje przejść między sekcjami

---

## 6. Grupa docelowa

### Odbiorcy:
- Klienci indywidualni
- Studenci
- Gracze komputerowi
- Osoby pracujące zdalnie

### Potrzeby użytkowników:
- Szybkie znalezienie produktu
- Przejrzyste ceny
- Intuicyjna nawigacja
- Responsywność (mobile-friendly)

---

## 7. Wymagania techniczne

- Obsługa nowoczesnych przeglądarek
- Poprawna struktura HTML5
- Responsywność (RWD)
- Optymalizacja ładowania strony
- Brak błędów JavaScript

---

## 8. Wymagania prawne

W przypadku wdrożenia produkcyjnego:

- Polityka prywatności
- Informacja o cookies (RODO)
- Regulamin sklepu
- Prawa autorskie do grafik i treści
- Certyfikat SSL (HTTPS)

---

## 9. Standaryzacja

### WCAG 2.1
- Odpowiedni kontrast kolorów
- Poprawne znaczniki semantyczne
- Możliwość obsługi klawiaturą
- Opisy alternatywne (alt)

### SEO
- Meta tagi
- Poprawna hierarchia nagłówków
- Semantyczne znaczniki (header, nav, section, footer)
- Przyjazne adresy URL (po wdrożeniu backendu)

---

## 10. Standard końcowy projektu

Projekt powinien:
- Działać bez błędów
- Być responsywny
- Mieć czytelną strukturę kodu
- Posiadać dokumentację techniczną
- Być gotowy do dalszej rozbudowy (backend + koszyk)

---

## 11. Dokumentacja

### Dokumentacja techniczna
- Opis funkcji `showPage()`
- Komentarze w kodzie JavaScript
- Struktura sekcji HTML

### Dokumentacja projektowa
- Opis logiki biznesowej
- Struktura kategorii
- Możliwości skalowania systemu