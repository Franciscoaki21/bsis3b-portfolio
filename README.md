# BSIS-3B Dev Duo Portfolio

Portfolio website of two BSIS students, built with **CodeIgniter 4** (MVC + OOP) and **Bootstrap 5**.

## Members

| No. | Name | GitHub | Module owner of |
| --- | ---- | ------ | --------------- |
| 1 | Achilles Francisco | [@Franciscoaki21](https://github.com/Franciscoaki21) | Controllers, Models, OOP classes |
| 2 | Jessa Muares | [@Jssamy056](https://github.com/Jssamy056) | Views, interface, CSS |

**Section:** BSIS-3B, City College of Calapan
**Subject / Instructor:** (write here)

## Pages

Home, About us, Projects, Our school (Vision, Mission, Philosophy), Developer info, Contact (validated form, nothing saved to a database).

## How to install and run

Requirements: PHP 8.2 or higher with the `intl` and `mbstring` extensions enabled.

```
git clone https://github.com/Franciscoaki21/bsis3b-portfolio.git
cd bsis3b-portfolio
php spark serve --port 8081
```

Open http://localhost:8081/ . A `.env` file is included in the zip; if it is missing, copy `env` to `.env`.

## Project structure (MVC)

| Folder / file | Role |
| ------------- | ---- |
| `app/Controllers/Home.php` | Controller: one method per page, plus `sendMessage()` for the form |
| `app/Models/MemberModel.php`, `ProjectModel.php` | Models: sample data returned as objects |
| `app/Entities/*.php` | OOP classes (see the table below) |
| `app/Views/` | Views: `layouts/main.php` plus one file per page, no business logic |
| `app/Config/Site.php` | Site text (school, vision, mission, philosophy) |
| `app/Config/Routes.php` | URL routes |
| `public/css/site.css` | Custom design |

## OOP concepts and where they are used

| Concept | File and method |
| ------- | --------------- |
| Classes and objects | `Member`, `Project`, created in `MemberModel::all()` and `ProjectModel::all()` |
| Encapsulation | `Person.php`, `Member.php`, `Project.php`: private/protected properties with getters and setters |
| Inheritance | `Member extends Person` in `Member.php` |
| Abstraction | `abstract class Person` and `abstract describe()` in `Person.php` |
| Interface | `Describable.php`, implemented by `Person` and `Project` |
| Polymorphism | `describe()` in `Member.php` and `Project.php` (same method, different result) |

## Git workflow

- Each member works in their own branch (`feature/...`); nobody commits directly to `main`.
- Changes are merged through a pull request that the other member reviews.
- Clear commit messages, for example: `Add Project entity with getters and setters`.

## Hosting

Works on any PHP 8.2+ host. For static hosting (Netlify), a static copy of the pages can be generated.
