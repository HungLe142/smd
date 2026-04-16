# SMD Simple PHP Demo

SMD is a simple syllabus management demo built with PHP, HTML, and CSS.

## Overview

This project provides a basic prototype for:

- managing syllabus information
- viewing syllabus details
- creating and editing records
- switching demo roles
- simulating a simple approval workflow

## Technology

- PHP
- HTML
- CSS
- JSON file storage

## Project Structure

- index.php: dashboard and syllabus list
- login.php: switch demo role
- edit.php: create and update syllabus
- syllabus.php: syllabus detail page
- data/syllabuses.json: sample data storage
- assets/style.css: UI styling

## How to Run

1. Open the project folder.
2. Start the PHP development server:

    php -S 127.0.0.1:8000

3. Open this address in your browser:

    http://127.0.0.1:8000

## Demo Roles

You can switch between these roles from the role page:

- System Admin
- Lecturer
- Head of Department
- Academic Affairs
- Principal / Rector
- Student / Public User

## Notes

This is a simple prototype intended for learning and demonstration. It uses local JSON data instead of a database.
