@echo off
cd d:\Herd\gmc_motors
php ./vendor/bin/phpunit tests/Feature/WidgetsTest.php --colors=always
pause
