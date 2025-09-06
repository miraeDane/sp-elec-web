<?php 
declare(strict_types=1);

require_once 'autoloader.php';

spl_autoload_register('myAutoloader');

use Metahuman\Mutant\Hero\Hero as MutantHero; 
use Metahuman\Mutant\Villain\Villain as MutantVillain; 
use Metahuman\NonMutant\Hero\Hero as NonMutantHero;
use Metahuman\NonMutant\Villain\Villain as NonMutantVillain;


$mutantHero1 = new MutantHero('Steven Rogers', 'Captain America','Superhuman strength, agility, enhanced reflexes, and an indestructible shield', 'World War II with the Super-Soldier Serum, Rogers fought against the Nazis as Captain America.', 'I want to uphold justice, and freedom' );

$mutantVillain1 = new MutantVillain('Johann Schmidt', 'Red Skull', 'Enhanced strength, expert hand-to-hand combatant, skilled strategist', ' a Super-Soldier Serum developed by the regime of Hitler', 'I initially served the Nazi regime, later pursues power and world domination');

$nonMutantHero1 = new NonMutantHero('Tony Stark', 'Iron Man','Genius-level intellect, Powered Armor Suit (repulsor blasts, flight, super strength)', ' Industrialist and genius inventor, Stark built a powered suit of armor to escape captivity and later used it to fight crime as Iron Man.', 'I was initially driven by personal growth, later becomes a key member for global protection.' );

$nonMutantVillain1 = new NonMutantVillain('Obadiah Stane', 'Iron Monger', 'Genius-level intellect, skilled businessman, and engineer. Pilots a heavily armed suit of powered armor similar to Iron Mans suit.', '  a wealthy industrialist and business rival to Tony Stark (Iron Man).', 'I was driven by a desire for power, control, and financial gain');

echo '***********************************************************************<br>';
echo $mutantHero1->avengerName();
echo $mutantHero1->superPower();
echo $mutantHero1->location();
echo $mutantHero1->genetic();
echo $mutantHero1->motivation();
echo '***********************************************************************<br>';
echo $mutantVillain1->avengerName();
echo $mutantVillain1->superPower();
echo $mutantVillain1->location();
echo $mutantVillain1->genetic();
echo $mutantVillain1->motivation();
echo '***********************************************************************<br>';
echo $nonMutantHero1->avengerName();
echo $nonMutantHero1->superPower();
echo $nonMutantHero1->location();
echo $nonMutantHero1->genetic();
echo $nonMutantHero1->motivation();
echo '***********************************************************************<br>';
echo $nonMutantVillain1->avengerName();
echo $nonMutantVillain1->superPower();
echo $nonMutantVillain1->location();
echo $nonMutantVillain1->genetic();
echo $nonMutantVillain1->motivation();
echo '***********************************************************************<br>';


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avengers Profile</title>
</head>
<body>
    
</body>
</html>