<?php

use Image\imgTag;

require_once 'autoloader.php';

$filePath = 'C:\\Codes\\sp_elec_web\\libretto\\src\\CSSGenerator\\output.html';

$html = new \HtmlGenerator\Html();
$htmlContent = $html->html()
    ->head()
    ->meta()->setAttribute('charse', 'UTF-8')->closeBracket()
    ->meta()->setAttribute('name', 'author')->setAttribute('content', 'Roderick Bandalan')->closeBracket()
    ->title()->setText('Libretto Books')->closeBracket()
    ->closeTag('head')

    ->body()->closeBracket()
    ->section()->setAttribute('id', 'header')->closeBracket()
    ->section()->setAttribute('id', 'lefthead')->closeBracket()->closeTag('section')
    ->section()->setAttribute('id', 'righthead')->closeBracket()->closeTag('section')
    ->closeTag('section')
    

    ->section()->setAttribute('id', 'mainmenubar')->closeBracket()
    ->ul()->setAttribute('id', 'mainmenu')->closeBracket()
    ->li()->a()->setAttribute('href', '#')->setText('Home')->closeBracket()
    ->closeTag('a')->closeTag('li')
    ->li()->a()->setAttribute('href', '#')->setText('Reading')->closeBracket()
    ->closeTag('a')
    ->ul()->setAttribute('id','sub1')->closeBracket()
    ->li()->a()->setAttribute('href', '#')->closeBracket()->setText('Novels')->closeBracket()
    ->closeTag('a')->closeTag('li')
    ->li()->a()->setAttribute('href', '#')->closeBracket()->setText('Hardbound')->closeBracket()
    ->closeTag('a')->closeTag('li')
    ->li()->a()->setAttribute('href', '#')->closeBracket()->setText('Paperback')->closeBracket()
    ->closeTag('a')->closeTag('li')
    ->li()->a()->setAttribute('href', '#')->closeBracket()->setText('Comics')->closeBracket()
    ->closeTag('a')->closeTag('li')
    ->li()->a()->setAttribute('href', '#')->closeBracket()->setText('Categories')->closeBracket()
    ->closeTag('a')->closeTag('li')
    ->closeTag('ul')->closeTag('li')
    ->li()->a()->setAttribute('hre','#')->closeBracket()->setText('Featured')->closeTag('a')->closeTag('li')
    ->li()->a()->setAttribute('hre','#')->closeBracket()->setText('Orders')->closeTag('a')->closeTag('li')
    ->li()->a()->setAttribute('hre','#')->closeBracket()->setText('Deal &amp; Offers')->closeTag('a')->closeTag('li')
    ->closeTag('ul')
    ->closeTag('section')


    
    
    
    
    ->close();


file_put_contents($filePath, $htmlContent);

