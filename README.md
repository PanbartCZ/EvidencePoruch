# Evidence poruch
 
Webová aplikace pro hlášení a evidenci technických poruch v budovách (např. ve škole). Uživatelé nahlašují závady, technici je řeší a zapisují postup řešení a správce spravuje uživatele i celý systém.
 
Aplikace je dostupná na adrese **https://poruchy.oa-vm.cz** a je postavená na frameworku **Laravel 12** (PHP 8.2+).
 
---
 
## Obsah
 
1. [Uživatelské role](#uživatelské-role)
2. [Registrace a přihlášení](#registrace-a-přihlášení)
3. [Přehled (dashboard)](#přehled-dashboard)
4. [Nahlášení poruchy](#nahlášení-poruchy)
5. [Detail poruchy](#detail-poruchy)
6. [Řešení poruchy (technik a správce)](#řešení-poruchy-technik-a-správce)
7. [Kontakty](#kontakty)
8. [Správa uživatelů (správce)](#správa-uživatelů-správce)
9. [Můj profil](#můj-profil)
10. [Správa místností (správce)](#správa-místností-správce)
 
---
 
## Uživatelské role
 
| Akce | Uživatel | Technik | Správce |
|---|:---:|:---:|:---:|
| Prohlížení přehledu a seznamu poruch | ✓ | ✓ | ✓ |
| Nahlášení nové poruchy | ✓ | ✓ | ✓ |
| Úprava profilu, změna hesla | ✓ | ✓ | ✓ |
| Změna stavu, priority a přiřazení technika | | ✓ | ✓ |
| Zápis záznamu o řešení | | ✓ | ✓ |
| Mazání poruch | | | ✓ |
| Správa uživatelů (role, mazání) | | | ✓ |
| Správa místností (přidávání, úprava, mazání) | | | ✓ |
 
Každý nově registrovaný účet dostane roli **Uživatel**. Roli technika nebo správce může přidělit pouze správce.
 
---
 
## Registrace a přihlášení
 
**Registrace:** Na přihlašovací stránce zvolte registraci a vyplňte jméno, příjmení, e-mail, telefonní číslo a heslo (alespoň 8 znaků, zadává se dvakrát). E-mail i telefonní číslo musí být ve správném formátu a nesmí být v systému již registrované.
 
**Přihlášení:** Zadejte e-mail a heslo. Po přihlášení se zobrazí hlavní přehled.
 
**Pamatovat si mě:** Pokud při přihlášení zaškrtnete políčko „Pamatovat si mě“, nebudete se při příští návštěvě adresy **https://poruchy.oa-vm.cz/home** muset znovu přihlašovat.
 
---
 
## Přehled (dashboard)
 
Hlavní stránka po přihlášení obsahuje:
 
- **Statistiky** – celkový počet hlášení a počty poruch ve stavech *Nové*, *V řešení* a *Vyřešeno*.
- **Filtr** – vyhledávání podle čísla poruchy, lokace, popisu nebo kategorie a výběr konkrétní lokace a stavu. Tlačítkem **Filtrovat** filtr použijete, tlačítkem **Vynulovat** ho zrušíte.
- **Tabulku hlášení** – datum, budova/místnost, kategorie, priorita a stav. Kliknutím na poruchu otevřete její detail.
- **Graf hlášení podle stavů**.
 
V menu najdete také odkazy **Nahlásit poruchu**, **Detailní poruchy**, **Můj profil**, **Kontakty** a pro správce navíc **Správa uživatelů** a **Správa místností**.
 
V horní liště je vyhledávací pole, pomocí kterého můžete z kterékoli stránky vyhledat poruchy podle zadaných slov. Vpravo se zobrazuje jméno přihlášeného uživatele, ikona s jeho iniciálami a role. Kliknutím na kteroukoli z těchto položek přejdete na stránku **Můj profil**.
 
---
 
## Nahlášení poruchy
 
1. Klikněte na **Nahlásit poruchu**.
2. Vyberte **kategorii** závady:
   - HW / Počítače
   - SW / Aplikace
   - Síť / Internet
   - Elektro
   - Nábytek
   - Ostatní / Údržba
3. Zvolte **prioritu**: Nízká, Střední, Vysoká nebo Kritická.
4. Vyberte **lokaci** postupně podle budovy, části budovy, patra a místnosti. Místo můžete volitelně upřesnit vlastním textem.
5. Napište **popis závady** (nejvýše 2000 znaků).
6. Volitelně přiložte **fotografie** – nejvýše 5 souborů ve formátu JPG, PNG nebo WebP, každý do velikosti 10 MB.
7. Odešlete formulář.
 
Porucha nahlášená běžným uživatelem má vždy stav **Nové** a nemá zatím přiřazeného technika. Technik nebo správce může při nahlašování rovnou nastavit stav i technika.
 
---
 
## Detail poruchy
 
Detail poruchy zobrazuje stav, prioritu, lokaci, kategorii, datum nahlášení, oznamovatele, přiřazeného technika, popis závady, přiložené fotografie a historii záznamů o řešení.
 
- Odkazem **← Zpět na přehled** se vrátíte na hlavní stránku.
- Tlačítkem **Tisk** otevřete náhled tisku detailu poruchy.
 
---
 
## Řešení poruchy (technik a správce)
 
Technici a správci mají na detailu poruchy k dispozici sekci **Správa poruchy**, kde mohou:
 
- změnit **stav** (Nové → V řešení → Vyřešeno),
- změnit **prioritu**,
- **přiřadit technika** (nebo zvolit „Nepřiřazeno“).
 
V sekci **Přidat záznam o řešení** se zapisuje postup práce: datum zahájení, datum dokončení a popis řešení (povinný). K jedné poruše lze zapsat více záznamů, které se zobrazují v části **Záznamy řešení**.
 
Správce může poruchu také **smazat** tlačítkem **Smazat** v tabulce na přehledu.
 
---
 
## Kontakty
 
Na stránce **Kontakty** si může každý uživatel zobrazit kontakty na správce a techniky. U každého kontaktu je uvedeno:
 
- jméno,
- e-mail,
- telefonní číslo,
- specializace (pouze u techniků).
 
Mezi kontakty na správce a na techniky lze jednoduše přepínat.
 
---
 
## Správa uživatelů (správce)
 
Stránka **Správa uživatelů** zobrazuje všechny účty seřazené podle role (správci, technici, uživatelé). Správce zde může:
 
- změnit **roli** uživatele (Uživatel / Technik / Správce),
- u technika vyplnit **specializaci** (u role Technik je povinná),
- **smazat** uživatele.
 
---
 
## Můj profil
 
Na stránce **Můj profil** může každý uživatel:
 
- změnit jméno, příjmení, e-mail a telefon (**Uložit změny**),
- změnit heslo – zadá současné heslo a dvakrát nové (**Změnit heslo**),
- **smazat svůj účet** – pro potvrzení je nutné zadat heslo.
 
---
 
## Správa místností (správce)
 
Stránka **Správa místností** zobrazuje stromovou strukturu všech místností uspořádanou podle budov, částí budov a pater. Správce zde může:
 
- přidat novou budovu (**Přidat budovu**),
- přidat novou část budovy, patro nebo místnost (**Přidat**),
- upravit název položky (**Upravit**),
- smazat budovu, část budovy, patro nebo místnost (**Smazat**).
 