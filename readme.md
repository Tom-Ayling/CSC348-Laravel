When cloning to new machine,

cd into project
```
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate
    php artisan db:seed
    
    # for lsp
    php artisan ide-helper:generate && php artisan ide-helper:meta && php artisan ide-helper:models -N
    composer global require laravel/lsp 
```
