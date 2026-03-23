<?php
function q($k, $d=''){ return isset($_GET[$k]) ? trim((string)$_GET[$k]) : $d; }
function qi($k, $d=0){ return isset($_GET[$k]) ? (int)$_GET[$k] : $d; }
function qf($k, $d=0.0){ return isset($_GET[$k]) ? (float)$_GET[$k] : $d; }
function hs($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$jsonPath = __DIR__ . '/BattlePass.json';
$config = [
    'motd_bp' => '',
'reward_track' => []
];

if (is_file($jsonPath)) {
    $raw = file_get_contents($jsonPath);
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $config = array_merge($config, $decoded);
    }
}

$rewardTrack = isset($config['reward_track']) && is_array($config['reward_track']) ? $config['reward_track'] : [];

$name      = q('name', 'Player');
$steamid   = q('steamid', 'UNKNOWN');
$vip       = q('vip', 'Member');

$xp        = qi('xp', 0);
$level     = qi('level', 1);
$nextxp    = qi('nextxp', 0);
$max       = qi('max', 52);
$final     = qi('final', 0);

$hp        = qi('hp', 100);
$armor     = qi('armor', 100);
$knife     = qi('knife', 250);
$reload    = qf('reload', 2.5);
$damage    = qi('damage', 0);
$gravity   = qi('gravity', 0);
$fall      = qi('fall', 0);
$flash     = qi('flash', 0);

$weaponmenu = qi('weaponmenu', 0);
$awpunlock  = qi('awpunlock', 0);
$doublejump = qi('doublejump', 0);
$parachute  = qi('parachute', 0);
$healthnade = qi('healthnade', 0);
$revive     = qi('revive', 0);
$fastsniper = qi('fastsniper', 0);
$c4timer    = qi('c4timer', 0);

$progress = $final ? 100 : ($nextxp > 0 ? max(0, min(100, (int)round(($xp / $nextxp) * 100))) : 0);

$currentUpgrades = [
    "HP: {$hp}",
"Armor: {$armor}",
"Knife Speed: {$knife}",
"Reload Cap: " . number_format($reload, 2) . "s",
"Damage Bonus: +{$damage}%",
"Gravity Reduction: {$gravity}%",
"Fall Damage Resistance: {$fall}%",
"Flash Resistance: {$flash}%"
];

if ($weaponmenu) $currentUpgrades[] = "Weapon Menu Unlocked";
if ($awpunlock)  $currentUpgrades[] = "AWP Unlock Active";
if ($doublejump) $currentUpgrades[] = "Double Jump Unlocked";
if ($parachute)  $currentUpgrades[] = "Parachute Unlocked";
if ($healthnade) $currentUpgrades[] = "Health Grenade Unlocked";
if ($revive)     $currentUpgrades[] = "Revive Unlocked";
if ($fastsniper) $currentUpgrades[] = "Fast Sniper Switch Unlocked";
if ($c4timer)    $currentUpgrades[] = "C4 Timer Unlocked";
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>MENA LEGACY Battle Pass</title>
</head>
<body bgcolor="#071021" text="#F4F1E8" link="#D8C39A" vlink="#D8C39A" alink="#D8C39A">

<table width="100%" border="0" cellspacing="0" cellpadding="10" bgcolor="#071021">
<tr>
<td align="center">

<table width="980" border="0" cellspacing="0" cellpadding="0" bgcolor="#071021">

<tr>
<td bgcolor="#0F1B34" style="border:1px solid #4A3F2A;" cellpadding="0">
<table width="100%" border="0" cellspacing="0" cellpadding="16">
<tr>
<td>
<font face="Tahoma" size="6" color="#F4F1E8"><b>MENA LEGACY</b></font><br>
<font face="Tahoma" size="3" color="#D8C39A"><b>BATTLE PASS</b></font>
<hr color="#4A3F2A">

<font face="Tahoma" size="2" color="#AAB3C7">
<b><font color="#D8C39A">Player:</font></b> <?= hs($name) ?><br>
<b><font color="#D8C39A">SteamID:</font></b> <?= hs($steamid) ?><br>
<b><font color="#D8C39A">VIP Status:</font></b> <?= hs($vip) ?><br>
<b><font color="#D8C39A">Status:</font></b> <?= $final ? 'MAX LEVEL' : 'PROGRESSING' ?>
</font>
</td>
</tr>
</table>
</td>
</tr>

<tr><td height="12"></td></tr>

<tr>
<td>
<table width="100%" border="0" cellspacing="8" cellpadding="0">
<tr>
<td width="25%" bgcolor="#12203C" style="border:1px solid #4A3F2A;">
<table width="100%" border="0" cellspacing="0" cellpadding="12">
<tr><td align="center">
<font face="Tahoma" size="2" color="#AAB3C7"><b>XP</b></font><br>
<font face="Tahoma" size="5" color="#F4F1E8"><b><?= $xp ?></b></font>
</td></tr>
</table>
</td>
<td width="25%" bgcolor="#12203C" style="border:1px solid #4A3F2A;">
<table width="100%" border="0" cellspacing="0" cellpadding="12">
<tr><td align="center">
<font face="Tahoma" size="2" color="#AAB3C7"><b>LEVEL</b></font><br>
<font face="Tahoma" size="5" color="#F4F1E8"><b><?= $level ?>/<?= $max ?></b></font>
</td></tr>
</table>
</td>
<td width="25%" bgcolor="#12203C" style="border:1px solid #4A3F2A;">
<table width="100%" border="0" cellspacing="0" cellpadding="12">
<tr><td align="center">
<font face="Tahoma" size="2" color="#AAB3C7"><b>NEXT XP</b></font><br>
<font face="Tahoma" size="5" color="#F4F1E8"><b><?= $final ? 'MAX' : $nextxp ?></b></font>
</td></tr>
</table>
</td>
<td width="25%" bgcolor="#12203C" style="border:1px solid #4A3F2A;">
<table width="100%" border="0" cellspacing="0" cellpadding="12">
<tr><td align="center">
<font face="Tahoma" size="2" color="#AAB3C7"><b>PROGRESS</b></font><br>
<font face="Tahoma" size="5" color="#F4F1E8"><b><?= $progress ?>%</b></font>
</td></tr>
</table>
</td>
</tr>
</table>
</td>
</tr>

<tr>
<td bgcolor="#0F1B34" style="border:1px solid #4A3F2A;">
<table width="100%" border="0" cellspacing="0" cellpadding="10">
<tr>
<td>
<font face="Tahoma" size="2" color="#D8C39A"><b>PROGRESS BAR</b></font><br>
<table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#0A1428" style="border:1px solid #4A3F2A;">
<tr>
<td width="<?= $progress ?>%" bgcolor="#D8C39A" height="18"></td>
<td width="<?= 100 - $progress ?>%"></td>
</tr>
</table>
</td>
</tr>
</table>
</td>
</tr>

<tr><td height="14"></td></tr>

<tr>
<td bgcolor="#0F1B34" style="border:1px solid #4A3F2A;">
<table width="100%" border="0" cellspacing="0" cellpadding="14">
<tr>
<td>
<font face="Tahoma" size="4" color="#D8C39A"><b>CURRENT UPGRADES</b></font>
<hr color="#4A3F2A">

<table width="100%" border="0" cellspacing="8" cellpadding="0">
<?php
$count = 0;
foreach($currentUpgrades as $u):
    if($count % 2 == 0) echo '<tr>';
    ?>
    <td width="50%" bgcolor="#12203C" style="border:1px solid #2C3A5C;">
    <table width="100%" border="0" cellspacing="0" cellpadding="10">
    <tr>
    <td><font face="Tahoma" size="2" color="#F4F1E8"><?= hs($u) ?></font></td>
    </tr>
    </table>
    </td>
    <?php
    $count++;
    if($count % 2 == 0) echo '</tr>';
    endforeach;
    if($count % 2 != 0) echo '<td width="50%"></td></tr>';
    ?>
    </table>
    </td>
    </tr>
    </table>
    </td>
    </tr>

    <tr><td height="14"></td></tr>

    <tr>
    <td bgcolor="#0F1B34" style="border:1px solid #4A3F2A;">
    <table width="100%" border="0" cellspacing="0" cellpadding="14">
    <tr>
    <td>
    <font face="Tahoma" size="4" color="#D8C39A"><b>BATTLE PASS REWARD TRACK</b></font>
    <hr color="#4A3F2A">

    <table width="100%" border="0" cellspacing="8" cellpadding="0">
    <?php for($i = 1; $i <= $max; $i++): ?>
    <?php
    $key = (string)$i;
    $rewards = isset($rewardTrack[$key]) && is_array($rewardTrack[$key]) ? $rewardTrack[$key] : ['Reward not set'];
    $unlocked = ($i <= $level);
    if((($i - 1) % 2) == 0) echo '<tr>';
    ?>
    <td width="50%" valign="top" bgcolor="<?= $unlocked ? '#163024' : '#12203C' ?>" style="border:1px solid <?= $unlocked ? '#4DAA76' : '#2C3A5C' ?>;">
    <table width="100%" border="0" cellspacing="0" cellpadding="10">
    <tr>
    <td>
    <font face="Tahoma" size="1" color="<?= $unlocked ? '#7ED6A3' : '#AAB3C7' ?>">
    <b><?= $unlocked ? 'UNLOCKED' : 'LOCKED' ?></b>
    </font><br>
    <font face="Tahoma" size="3" color="#F4F1E8"><b>Level <?= $i ?></b></font><br><br>

    <?php foreach($rewards as $r): ?>
    <font face="Tahoma" size="2" color="#D8C39A">- <?= hs($r) ?></font><br>
    <?php endforeach; ?>
    </td>
    </tr>
    </table>
    </td>
    <?php
    if(($i % 2) == 0) echo '</tr>';
    endfor;
    if(($max % 2) != 0) echo '<td width="50%"></td></tr>';
    ?>
    </table>
    </td>
    </tr>
    </table>
    </td>
    </tr>

    </table>

    </td>
    </tr>
    </table>

    </body>
    </html>
