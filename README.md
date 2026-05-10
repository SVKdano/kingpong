# kingpong

!!! To run this app in dev environment use php artisan serve (1st terminal) and npm run dev (2nd terminal) !!!

Nemôžem mať na FTP súbor hot v public/
Možnosť spúšťať build priamo na servery cez SSH.

Generovanie componentu php artisan make:component PRIECINOK/Component --view

Pridanie Route: Route::get('/miestnost', function () { return view('components.place.place'); });