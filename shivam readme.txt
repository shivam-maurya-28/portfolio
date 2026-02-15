to send mail after inserted into db table
-> config env file with email and password.
-> make mailable 
    php artisan make:mail contactAdminMail
    php artisan make:mail contactClientMail.
-> define the subject and data and view file  in mailable contactAdminMail.php and contactClientMail
-> now create the view file as msg which send to receiver.
->call the mailable class from controller with form data .
