<?php
declare(strict_types=1);
const LEVEL = ['r' => ['red', 'Dayan', 'Sürməyə davam etmə'], 'y' => ['yel', 'Ustaya get', 'Tezliklə yoxlat'], 'g' => ['grn', 'Təcili deyil', 'Vaxt tapanda yoxlat'], 'i' => ['inf', 'Məlumat', 'Adətən nasazlıq deyil']];
const ICONS = ['cam'=>'M4 7h11v7H4zM15 9l5-2v7l-5-2M9 14v7M6 21h6','bell'=>'M6 17V11a6 6 0 0 1 12 0v6l2 2H4zM10 21h4M12 3v2','book'=>'M5 4h13v16H7a2 2 0 0 1-2-2zM5 18a2 2 0 0 1 2-2h11M9 8h5','pin'=>'M12 21c-5-6-7-8.500-7-12a7 7 0 0 1 14 0c0 3.500-2 6-7 12zM12 6.500a2.500 2.500 0 1 0 0 5 2.500 2.500 0 0 0 0-5z','calc'=>'M5 3h14v18H5zM8 7h8M8 12v.1M12 12v.1M16 12v.1M8 16v.1M12 16v.1M16 16v.1','list'=>'M4 6l1.500 1.500L8 5M4 12l1.500 1.500L8 11M4 18l1.500 1.500L8 17M12 6h8M12 12h8M12 18h8','vin'=>'M3 5h18v14H3zM7 9v6M10 9v6M13 9v6M17 9v6','home'=>'M3 11l9-8 9 8v10H3z','code'=>'M8 7l-5 5 5 5M16 7l5 5-5 5','lamp'=>'M12 3a6 6 0 0 1 4 10.5V16H8v-2.5A6 6 0 0 1 12 3zM9 20h6','sym'=>'M3 12h4l3-8 4 16 3-8h4','car'=>'M3 17v-5l3-6h12l3 6v5zM3 12h18M7 17v2M17 17v2',
'find'=>'M10.5 4a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13zM15.5 15.5L21 21','eng'=>'M6 9h3V6h6M12 6v3h4l2 3h3v6h-3l-2 2H9l-3-3H3v-5h3zM10 6H8','oil'=>'M2 10l4-1 3 3h6l6-4-5 9H7v-6M10 12V9M8 9h4M21 13v1',
'temp'=>'M10 14V4h3v10a3 3 0 1 1-3 0zM13 6h4M13 9h4M2 20c2-2 3 0 5 0M17 20c2-2 3 0 5 0','bat'=>'M3 7h18v12H3zM6 7V4h3v3M15 7V4h3v3M6 13h4M14 13h4M16 11v4','brk'=>'M12 5a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM12 8v5M12 16v.1M3 6a11 11 0 0 0 0 12M21 6a11 11 0 0 1 0 12',
'tyre'=>'M7 4c-5 5-4 10-1 14h12c3-4 4-9-1-14M12 7v6M12 16v.1M8 18v2M12 18v2M16 18v2','fuel'=>'M4 21V4h10v17zM4 10h10M14 12h3v5a2 2 0 0 0 4 0V9l-3-3M2 21h14','esp'=>'M6 13l2-5h8l2 5v3H6zM8 19c-2 1 1 2-1 3M17 19c-2 1 1 2-1 3',
'beam'=>'M10 5c-10 0-10 14 0 14 3-4 3-10 0-14zM15 6h6M15 10h6M15 14h6M15 18h6','low'=>'M10 5c-10 0-10 14 0 14 3-4 3-10 0-14zM15 6l6 2M15 10l6 2M15 14l6 2M15 18l6 2','turn'=>'M2 12l7-6v4h6V6l7 6-7 6v-4H9v4z',
'air'=>'M8 4a2 2 0 1 0 .1 0M6 10v7h6l3 4M17 8a4 4 0 1 0 .1 0M9 11l4 2','belt'=>'M12 3a2.500 2.500 0 1 0 .1 0M7 21v-8a5 5 0 0 1 10 0v8M8 11l8 8','steer'=>'M10 4a8 8 0 1 0 0 16 8 8 0 0 0 0-16zM10 10a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM2 12h6M12 12h6M10 14v6M21.500 7v7M21.500 18v.1',
'door'=>'M9 5h6l1 4v10H8V9zM8 10L3 14M16 10l5 4M8 13h8','glow'=>'M2 12h4c0-6 6-6 6 0s-5 5-3 0 9-6 9 0h4','pad'=>'M12 6a6 6 0 1 0 0 12 6 6 0 0 0 0-12zM4 5a11 11 0 0 0-2 7M4 19a11 11 0 0 1-2-7M20 5a11 11 0 0 1 2 7M20 19a11 11 0 0 0 2-7','serv'=>'M15 4a5 5 0 0 0-5 7l-7 7 3 3 7-7a5 5 0 0 0 7-6l-3 3-3-1-1-3 3-3z','key'=>'M7 9a4 4 0 1 0 .1 0M11 13h11v4M18 13v3',
'park'=>'M12 5a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM10.5 15.5v-7h2.200a2 2 0 0 1 0 4.200h-2.200M3 6a11 11 0 0 0 0 12M21 6a11 11 0 0 1 0 12',
'parkw'=>'M10 5a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM8.500 15.500v-7h2.200a2 2 0 0 1 0 4.200H8.500M21 7v7M21 17.500v.1',
'warn'=>'M12 3.500L22 20H2zM12 9.500v5M12 17.200v.1',
'hazard'=>'M12 3L22 20H2zM12 9.500L16.500 17h-9z',
'gear'=>'M12 6.500a5.500 5.500 0 1 0 0 11 5.500 5.500 0 0 0 0-11zM12 6.500V3M12 21v-3.500M6.500 12H3M21 12h-3.500M8.100 8.100L5.600 5.600M18.400 18.400l-2.500-2.500M15.900 8.100l2.500-2.500M5.600 18.400l2.500-2.500M12 9.500v3M12 14.800v.1',
'gtemp'=>'M12 6.500a5.500 5.500 0 1 0 0 11 5.500 5.500 0 0 0 0-11zM12 6.500V3M12 21v-3.500M6.500 12H3M21 12h-3.500M8.100 8.100L5.600 5.600M18.400 18.400l-2.500-2.500M15.900 8.100l2.500-2.500M5.600 18.400l2.500-2.500M12 9v3.500M12 14a.6.6 0 1 0 .1 0',
'evwarn'=>'M2 17v-4l3-6h9l3 5v5zM10.500 8l-3 4h3.500l-2.500 4M21 7v6M21 16.500v.1',
'hood'=>'M3 18v-4l4-2h11l3 3v3zM7 12L14 4l5 2M6 18v2M18 18v2',
'trunk'=>'M3 18v-5l3-1 3-4h6l3 4M3 18h18v-5M18 12l3-8M7 18v2M17 18v2',
'cat'=>'M2 14h4l2-3h8l2 3h4M6 14l2 3h8l2-3M9 8c-1.500-2 1.500-2 0-4M12 8c-1.500-2 1.500-2 0-4M15 8c-1.500-2 1.500-2 0-4',
'oillvl'=>'M2 8l4-1 3 3h6l6-4-5 7H7V8M3 18c2-2 4 2 6 0s4 2 6 0 4 2 6 0',
'coollvl'=>'M4 5v14h16V5M10 4h4M12 4v7M4 13c2-2 3 2 5 0s4 2 6 0 3 1 5 0',
'dpf'=>'M2 12h3M19 12h3M5 7h14v10H5zM9 10v.1M12 10v.1M15 10v.1M10.500 12.300v.1M13.500 12.300v.1M9 14.500v.1M12 14.500v.1M15 14.500v.1',
'adblue'=>'M3 20h18M4 20v-7h10l3 3v4M9 3c-2 3-3 4-3 5.500a3 3 0 0 0 6 0C12 7 11 6 9 3zM19 4v5M17 7l2 2 2-2',
'fuelwater'=>'M3 20V4h8v16zM3 9h8M17 4c-2 3-3 4-3 5.500a3 3 0 0 0 6 0C20 8 19 7 17 4zM14 17c1.500-1.500 2.500 1.500 4 0s2 1 3 0',
'ffilter'=>'M4 21V4h9v17zM4 9h9M2 21h13M17 5h5l-1.500 3v5h-2V8z',
'airoff'=>'M7 4a2 2 0 1 0 .1 0M5 10v7h6l3 4M16 8a4 4 0 1 0 .1 0M3 3l18 18',
'susp'=>'M3 11l3-5h12l3 5v3H3zM8 17h8M8 20h8M12 14v3',
'crash'=>'M2 16v-4l2-4h5l2 4v4zM22 16v-4l-2-4h-3M14 6l-1.500 4H16l-2 4',
'bulb'=>'M10 3a6 6 0 0 0-3.500 10.800V17h7v-3.200A6 6 0 0 0 10 3zM8 20h4M20 6v7M20 16.500v.1',
'lampadj'=>'M9 5c-8 0-8 14 0 14 2.500-4 2.500-10 0-14zM14 9l4 1.500M14 14l4 1.500M21 6v12M19.500 7.500L21 6l1.500 1.500M19.500 16.500L21 18l1.500-1.500',
'keyno'=>'M7 9a4 4 0 1 0 .1 0M11 13h9v4M16 13v3M20 4v4M20 10v.1',
'keybat'=>'M6 11a3.500 3.500 0 1 0 .1 0M9.500 14.500H16v3M13 16h5v4M12 4h8v5h-8zM20 5.500h1.500v2H20',
'steerlock'=>'M9 4a7 7 0 1 0 0 14A7 7 0 0 0 9 4zM9 9.500a1.500 1.500 0 1 0 .1 0M2 11h5.500M10.500 11H16M9 12.500V18M15 17h7v5h-7zM16.500 17v-1.500a2 2 0 0 1 4 0V17',
'turtle'=>'M4 15a7 6.500 0 0 1 13 0zM17 14c1-3 4-3 4.500-1 .3 1.500-1.500 2-4.500 2M6 15v3h2v-3M13 15v3h2v-3M8 11l2.500 1.500L13 11',
'espoff'=>'M7 9l1.500-4h7L17 9v3H7zM9 14c-2 1 1 1.500-1 2.500M16 14c-2 1 1 1.500-1 2.500M3 3l18 18',
'washer'=>'M3 15c3-5 15-5 18 0l-3 5H6zM12 11V8M12 8c-1-3-4-3-5 0M12 8c1-3 4-3 5 0M12 4v.1',
'brkfl'=>'M10 5a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM10 8c-2 2.500-2.500 3.500-2.500 4.700a2.500 2.500 0 0 0 5 0C12.500 11.500 12 10.500 10 8zM21 6v7M21 16.500v.1',
'brkhot'=>'M12 9a5.500 5.500 0 1 0 0 11 5.500 5.500 0 0 0 0-11zM12 12v3M12 17v.1M8 6c-1.500-1.500 1.500-2 0-4M12 6c-1.500-1.500 1.500-2 0-4M16 6c-1.500-1.500 1.500-2 0-4',
'suspdn'=>'M3 10l3-5h12l3 5v3H3zM12 15v6M9 18.500l3 2.500 3-2.500',
'evhot'=>'M3 11h18v10H3zM6 11V9h3v2M15 11V9h3v2M12.500 12.500l-2.500 3.500h4l-2.500 3.500M10 6c-1.500-1.500 1.500-2 0-4M14 6c-1.500-1.500 1.500-2 0-4',
'evlow'=>'M2 7h17v11H2zM19 10.500h2.500v4H19M5 10v5M10.500 9v3.500M10.500 15.500v.1',
'evcold'=>'M2 10h12v10H2zM4 10V8h2.500v2M9.500 10V8H12v2M18.500 3v9M14.600 5.200l7.800 4.600M22.400 5.200l-7.800 4.600M6 15h4',
'carlock'=>'M2 16v-4l3-5h8l2 3M2 16h8M5 16v2M13 14h8v7h-8zM14.500 14v-1.500a2.500 2.500 0 0 1 5 0V14',
'oilmax'=>'M2 13l4-1 3 3h6l6-4-5 8H7v-6M12 9V2M9 5l3-3 3 3',
'oilq'=>'M2 11l4-1 3 3h4l4-3-3 8H7v-6M20 6v7M20 16.500v.1',
'oilchg'=>'M2 9l4-1 3 3h6l6-4-5 8H7V9M8 20h8M13.500 17.500L16 20l-2.500 2.500',
'afilter'=>'M4 6h16v12H4zM8 6v12M12 6v12M16 6v12M1 12h3M20 12h3',
'cap'=>'M4 21V4h9v17zM4 10h9M2 21h13M19 7a3 3 0 1 0 .1 0M19 9v2M19 16v4',
'plugw'=>'M7 3v5M13 3v5M4 8h12v4a6 6 0 0 1-12 0zM10 18v4M21 8v7M21 18.500v.1',
'avas'=>'M3 9h4l5-4v14l-5-4H3zM16 9l5 6M21 9l-5 6',
'cup'=>'M4 9h13v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5zM17 11h2a2 2 0 0 1 0 5h-2M8 6c-1.500-1.500 1.500-2 0-4M13 6c-1.500-1.500 1.500-2 0-4',
'dist'=>'M2 19v-5l2-4h5l2 4v5zM15 8l1-3h4l1 3v4h-6zM13 19h9M15 17l-2 2 2 2M20 17l2 2-2 2',
'radar'=>'M3 18v-4l3-6h7l3 6v4zM3 14h13M18.500 8c2 2.500 2 6 0 8.500M21 6c3 4 3 8.500 0 12.500M3 3l18 18',
'rain'=>'M3 11a5 5 0 0 1 9-3 4 4 0 0 1 7 3zM7 14l-1.500 4M12 14l-1.500 4M17 14l-1.500 4',
'hillw'=>'M2 20h20L22 9zM5 13l2-4h5l2 2.500M18 3v3M18 7.800v.1',
'spoil'=>'M2 18v-4l5-1 4-5h5l4 5v5zM17 4h6M20 4v4M6 18v2M16 18v2',
'roof'=>'M2 18v-4l5-2h13l2 2v4zM7 12l4-6M11 6c4-2 8 0 9 3M6 18v2M18 18v2',
'diff'=>'M4 3v6M20 3v6M4 6h16M12 6v12M4 15v6M20 15v6M4 18h16M9.500 9.500l5 5M14.500 9.500l-5 5',
'child'=>'M9 4a3 3 0 1 0 .1 0M4 20v-4a5 5 0 0 1 8-4M14 15h8v6h-8zM15.500 15v-1.500a2.500 2.500 0 0 1 5 0V15',
'shift'=>'M12 21V4M6 10l6-6 6 6',
'trail'=>'M2 6h13v10H2zM15 16h7M7 16a2.500 2.500 0 1 0 .1 0M5 11h7M9.500 8.500L12 11l-2.500 2.500',
'snow'=>'M12 2v20M3.300 7l17.400 10M20.700 7L3.300 17M9.500 3.500L12 6l2.500-2.500M9.500 20.500L12 18l2.500 2.500M4 10.500l3.500-1-1-3.500M20 13.500l-3.500 1 1 3.500M20 10.500l-3.500-1 1-3.500M4 13.500l3.500 1-1 3.500',
'lane'=>'M5 20L8 4M19 20L16 4M9.500 15l1-3h3l1 3v2.500h-5zM12 4v2',
'blind'=>'M4 18V9l2-5h5l2 5v9zM4 10h9M17 8c1.500 2 1.500 6 0 8M20 6c2.500 4 2.500 8 0 12',
'psensor'=>'M4 19V5h5a4 4 0 0 1 0 8H4M16 9c1.500 2 1.500 4 0 6M19.500 6c3 4 3 8 0 12',
'ssoff'=>'M12 4a8 8 0 1 1-7 4M5 3v5h5M9.500 15V9h2.500a1.800 1.800 0 0 1 0 3.600H9.500M12.500 12.600L14.500 15',
'speed'=>'M4 18a9 9 0 1 1 16 0M12 14l4-5M12 13a1 1 0 1 0 .1 0M20 3v3M18.500 4.500h3',
'cruise'=>'M4 18a9 9 0 1 1 16 0M12 14l-3-5M12 13a1 1 0 1 0 .1 0M17 3l4 1-1.500 3.500',
'rfog'=>'M15 5c10 0 10 14 0 14-3-4-3-10 0-14zM10 7H3M10 12H2M10 17H3M6.500 4c-2 3 2 5 0 8s2 5 0 8',
'ffog'=>'M9 5C-1 5-1 19 9 19c3-4 3-10 0-14zM14 7l7 2M14 12l7 2M14 17l7 2M17.500 4c-2 3 2 5 0 8s2 5 0 8',
'rheat'=>'M3 6h18v12H3zM8 16c-2-3 2-4 0-8M12.500 16c-2-3 2-4 0-8M17 16c-2-3 2-4 0-8',
'fheat'=>'M2 8c6-4 14-4 20 0l-3 10H5zM9 15.500c-2-3 2-4 0-7M12.500 15.500c-2-3 2-4 0-7M16 15.500c-2-3 2-4 0-7',
'pos'=>'M9 7C3 7 3 17 9 17c1.500-3 1.500-7 0-10zM15 7c6 0 6 10 0 10-1.500-3-1.500-7 0-10M2 5l1.500 1.500M1 12h1.500M2 19l1.500-1.500M22 5l-1.500 1.500M23 12h-1.500M22 19l-1.500-1.500',
'abeam'=>'M10 5c-10 0-10 14 0 14 3-4 3-10 0-14zM15 6h6M15 10h6M15 14h6M15 18h6M5.500 15l2-6 2 6M6.200 13h2.600',
'foot'=>'M12 4a8 8 0 1 0 0 16 8 8 0 0 0 0-16zM10 8h3l.5 5 2.500 1.500V16h-6z',
'hill'=>'M2 8l20 11H2zM8 7l1-3h5l3 2 1 4',
'plug'=>'M8 3v5M14 3v5M5 8h12v3a6 6 0 0 1-12 0zM11 17v2c0 3 7 3 8 0'];
function icon(string $n, int $z = 24): string {
  if ($n === 'abs') return "<svg width=\"$z\" height=\"$z\" viewBox=\"0 0 24 24\" aria-hidden=\"true\"><circle cx=\"12\" cy=\"12\" r=\"10\"/><text x=\"12\" y=\"15\" font-size=\"7.5\" font-weight=\"800\" text-anchor=\"middle\" fill=\"currentColor\" stroke=\"none\">ABS</text></svg>";
  if (str_starts_with($n, 'T:')) { $t = substr($n, 2); $f = [1 => 10, 2 => 9.5, 3 => 7.8, 4 => 6.6, 5 => 5.6][strlen($t)]; return "<svg width=\"$z\" height=\"$z\" viewBox=\"0 0 24 24\" aria-hidden=\"true\"><rect x=\"1.5\" y=\"5\" width=\"21\" height=\"14\" rx=\"3\"/><text x=\"12\" y=\"" . (12 + $f * .36) . "\" font-size=\"$f\" font-weight=\"800\" text-anchor=\"middle\" fill=\"currentColor\" stroke=\"none\">$t</text></svg>"; }
  return "<svg width=\"$z\" height=\"$z\" viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path d=\"" . ICONS[$n] . '"/></svg>';
}
function badge(string $lv): string { return '<em class="' . LEVEL[$lv][0] . '">' . LEVEL[$lv][1] . '</em>'; }
function page(string $title, string $h1, string $lead, string $body, int $nav = -1, string $extra = '', string $desc = ''): void {
  $test = cfg('test'); $path = strtok($_SERVER['REQUEST_URI'], '?');
  if ($test) header('X-Robots-Tag: noindex, nofollow');
  $n = ''; foreach ([['/', 'home', 'Ana'], ['/kod', 'code', 'Kodlar'], ['/lampa', 'lamp', 'Lampalar'], ['/elamet', 'sym', 'Əlamətlər'], ['/masinim', 'car', 'Maşınım']] as $i => [$u, $ic, $t]) $n .= "<a href=\"$u\"" . ($i === $nav ? ' aria-current="page"' : '') . '>' . icon($ic) . "$t</a>";
  $v = filemtime(PUB . '/style.css') . filemtime(PUB . '/app.js');
  echo '<!DOCTYPE html><html lang="az"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>', h($title), ' | UstaKod</title><meta name="description" content="', h($desc ?: $lead), '"><meta name="theme-color" content="#ffd21f">',
    $test ? '<meta name="robots" content="noindex,nofollow">' : '', '<link rel="canonical" href="', h(cfg('url') . $path), '"><meta property="og:title" content="', h($title), '"><meta property="og:description" content="', h($desc ?: $lead), '"><meta property="og:image" content="', h(cfg('url')), '/icon-512.png">',
    '<link rel="manifest" href="/manifest.json"><link rel="icon" href="/icon-192.png"><link rel="apple-touch-icon" href="/icon-192.png"><link rel="stylesheet" href="/style.css?', $v, '"></head><body>',
    $test ? '<p class="test">Sınaq versiyası. Mətnlər hələ usta tərəfindən yoxlanmayıb.</p>' : '',
    '<header><div class="w"><div class="bar"><a href="/">UstaKod</a><a href="/haqqinda">Haqqında</a></div><h1>', h($h1), '</h1>', $lead !== '' ? '<p>' . h($lead) . '</p>' : '', $extra, '</div></header><main>', $body, '</main><nav aria-label="Əsas"><div class="w">', $n, '</div></nav><script src="/app.js?', $v, '" defer></script></body></html>';
}
function searchbox(string $v = ''): string { return '<form class="find" action="/axtar" role="search"><input name="q" id="q" value="' . h($v) . '" placeholder="P0420 və ya “maşın titrəyir”" aria-label="Axtarış" maxlength="60" required><button aria-label="Axtar">' . icon('find') . '</button></form>'; }
function item(array $x): string { return '<a class="s" href="' . $x['url'] . '"><span>' . (preg_match('~^/(kod|marka)~', $x['url']) ? "<b>{$x['id']}</b> " : '') . h($x['title']) . (isset($x['brand']) ? '<small class="mut">' . h(brands()[$x['brand']]['name']) . '</small>' : '') . '</span>' . badge($x['level']) . '</a>'; }
function lis(array $a, string $t): string { return "<$t>" . implode('', array_map(fn($s) => '<li>' . h($s) . '</li>', $a)) . "</$t>"; }

function detail(array $x, int $nav): void {
  $B = isset($x['brand']) ? brands()[$x['brand']] : null; $code = $nav === 1; $red = $x['level'] === 'r'; $L = LEVEL[$x['level']];
  $small = $code && $x['level'] === 'y' && $x['id'][0] === 'P' ? 'Check engine yanıb-sönürsə, sürmə' : $L[2];
  $why = $x['why'] ? '<h2>Ehtimal olunan səbəblər</h2>' . lis($x['why'], $code ? 'ol' : 'ul') : '';
  $do = '<h2>' . ($red ? 'İndi nə et' : ($code ? 'Özün yoxla' : 'Nə etməli')) . '</h2>' . lis($x['do'], $red ? 'ol' : 'ul');
  $b = '<div class="st ' . $L[0] . '"><div class="w">' . icon($x['icon'] ?? ($code ? 'eng' : 'sym'), 30) . '<div>' . $L[1] . "<small>$small</small></div></div></div><div class=\"w c\">";
  $note = preg_match('/([12])-ci blok/u', $x['title'], $m) ? '<p class="mut">' . ($m[1] === '1' ? '1-ci blok: mühərrikin 1-ci silindr olan tərəfi.' : '2-ci blok: mühərrikin 1-ci silindr olmayan tərəfi (V tipli mühərriklərdə).') . '</p>' : '';
  $own = ''; if ($code && !$B) foreach (notes($x['id']) as $s => $t) $own .= '<li><b>' . h(brands()[$s]['name']) . ':</b> ' . h($t) . '</li>'; if ($own) $own = "<h2>Bəzi markalarda</h2><ul>$own</ul>";
  $b .= '<h2>Bu nə deməkdir?</h2><p>' . h($x['text']) . '</p>' . $note . ($B ? '<p class="mut">Yalnız ' . h($B['name']) . ' üçün. ' . h($B['note']) . '</p>' : '') . ($red ? $do . $why : $why . $do) . $own;
  $share = $x['title'] . ($code ? " ({$x['id']})" : '') . ': ' . cfg('url') . $x['url'];
  $b .= '<h2>Ustaya belə de</h2><div class="q" id="tip">“' . h($x['tip']) . '”</div><div class="row"><button class="btn" data-copy="tip" type="button">Kopyala</button><a class="btn k" rel="noopener" href="https://wa.me/?text=' . rawurlencode($share) . '">WhatsApp-da paylaş</a></div>';
  if (!empty($x['rel'])) { $b .= '<h2>Əlaqəli kodlar və lampalar</h2><div class="chips">'; foreach ($x['rel'] as $r) { $y = codes()[$r] ?? lamps()[$r]; $b .= '<a href="' . $y['url'] . '">' . h(isset(codes()[$r]) ? $r : $y['title']) . '</a>'; } $b .= '</div>'; }
  if ($code) { $k = array_keys($B ? $B['codes'] : codes()); $u = $B ? "/marka/{$x['brand']}" : '/kod'; $i = array_search($x['id'], $k, true); $b .= '<h2>Yaxın kodlar</h2><div class="chips">'; foreach (array_slice($k, max(0, min($i - 2, count($k) - 5)), 5) as $r) if ($r !== $x['id']) $b .= "<a href=\"$u/$r\">$r</a>"; $b .= '</div>'; }
  $b .= '<section data-vote="' . h($x['url']) . '"><h2>Kömək etdi?</h2><div class="row"><button class="btn" data-v="1" type="button">Hə</button><button class="btn" data-v="0" type="button">Yox</button></div><p role="status" class="mut"></p></section><p class="mut">Bu ilkin istiqamətdir, ustanın baxışını əvəz etmir. <a href="/haqqinda?s=' . rawurlencode($x['url']) . '#sehv">Səhv tapdım</a></p></div>';
  page($code ? "{$x['id']}" . ($B ? ' ' . $B['name'] : '') . ": {$x['title']}" : $x['title'], $code ? $x['id'] : $x['title'], $code ? $x['title'] . ($B ? ' (' . $B['name'] . ')' : '') : '', $b, $nav, '', $x['text']);
}
function v_home(): void {
  $g = ['Problem var' => [['/analiz', 'eng', 'Maşını analiz et', 'Lampa, əlamət və ya kodla'], ['/lampa', 'lamp', 'Panel lampası', 'Yanan lampanı şəkildən tap'], ['/elamet', 'sym', 'Əlamət', 'Titrəyir, qızır, səs gəlir'], ['/kod', 'code', 'Xəta kodu', 'Diaqnostika cihazının verdiyi kod']],
    'Mənim maşınım' => [['/surus', 'cam', 'Sürüş', 'Kamera xəritəsi və səsli xəbərdarlıq'], ['/masinim', 'car', 'Maşınım', 'Yağ, sığorta, hava xəbərdarlığı'], ['/xatirlat', 'bell', 'Xatırlatmalar', 'Vəsiqə, təkər, maye və filtrlər'], ['/xerc', 'fuel', 'Xərc dəftəri', 'Yanacaq sərfiyyatı və aylıq xərc'], ['/servis', 'book', 'Servis kitabçası', 'Təmir tarixçəsi, alıcıya göstər'], ['/park', 'pin', 'Harada saxladım?', 'Maşının yerini yadda saxla']],
    'Maşın alıram' => [['/almadan', 'list', 'Almadan əvvəl yoxla', 'Zavod qüsurları və yoxlama siyahısı'], ['/vin', 'vin', 'VIN kod', 'Marka, mühərrik və zavod qüsurları'], ['/gomruk', 'calc', 'Gömrük kalkulyatoru', 'Xaricdən gələn maşın üçün']]];
  $b = '<div class="w c"><a class="btn sos" href="/yolda">Yolda qaldım</a>'; foreach ($g as $h => $l) { $b .= "<h2>$h</h2>"; foreach ($l as [$u, $i, $t, $s]) $b .= "<a class=\"big\" href=\"$u\"><span class=\"ic\">" . icon($i, 28) . "</span><span><b>$t</b><small>$s</small></span></a>"; }
  $b .= '<h2>Tez-tez rast gəlinən kodlar</h2><div class="chips">'; foreach (['P0420', 'P0300', 'P0171', 'P0128', 'P0442', 'P0455'] as $c) $b .= "<a href=\"/kod/$c\">$c</a>";
  page('Maşının xəta kodu və panel lampaları', 'Maşında nə baş verir?', 'Kodu və ya problemi yaz, sadə dildə izah edək.', $b . '</div><a class="q" href="/lampa"><b>Qırmızı lampa yanır?</b><br>Təhlükəsiz yerdə dayan, sonra lampanı burada tap.</a></div>', 0, searchbox());
}
function v_codes(): void {
  $g = ['P00' => 'Klapanlar, sensor qızdırıcıları, turbo', 'P01' => 'Hava, temperatur, oksigen və yanacaq sensorları', 'P02' => 'Forsunka, yanacaq nasosu, turbo və qızma', 'P03' => 'Alışma və val sensorları', 'P04' => 'Katalizator, EGR, yanacaq buxarı və ventilyator', 'P05' => 'Sürət, boş dövrə, yağ təzyiqi, gərginlik, kruiz', 'P06' => 'İdarəetmə bloku, generator və qidalanma', 'P07' => 'Sürət qutusu', 'P08' => 'Sürət qutusu (əlavə)', 'P2' => 'Drossel, qaz pedalı, yanacaq qarışığı, dizel filtri', 'P0A' => 'Hibrid', 'U' => 'Bloklar arasında əlaqə', 'C' => 'ABS və şassi', 'B' => 'Airbag və kəmərlər'];
  $b = '<div class="w c"><h2>Tez-tez rast gəlinənlər</h2><div class="chips">'; foreach (['P0420', 'P0300', 'P0171', 'P0128', 'P0442', 'P0455', 'P0101', 'P0011', 'P0335', 'P0700', 'U0100', 'C0035'] as $c) $b .= "<a href=\"/kod/$c\">$c</a>";
  $b .= '</div><h2>Markaya aid kodlar</h2><div class="chips">'; foreach (brands() as $k => $x) $b .= "<a href=\"/marka/$k\">" . h($x['name']) . '</a>';
  $b .= '</div><h2>Bütün markalar üçün kodlar</h2>';
  foreach ($g as $p => $t) { $l = array_filter(codes(), fn($x) => str_starts_with($x['id'], $p)); $b .= "<details><summary><b>{$p}…</b> <span>$t</span> <i>" . count($l) . '</i></summary>' . implode('', array_map('item', $l)) . '</details>'; }
  page('Xəta kodları', 'Xəta kodları', count(codes()) . ' kod. Cihazın verdiyi kodu yaz və ya qrupdan seç.', $b . '<p class="mut" style="margin-top:16px">P1 ilə başlayan və bəzi B, C, U kodlarının mənası markadan asılıdır, onları yuxarıda maşının markası ilə tap.</p></div>', 1, searchbox());
}
function v_brand(string $k): void {
  $x = brands()[$k]; page($x['name'] . ' xəta kodları', $x['name'], count($x['codes']) . ' kod. Bunlar yalnız bu markaya aiddir.', '<div class="w c"><p class="mut">' . h($x['note']) . ' P0 ilə başlayan kodlar üçün <a href="/kod">ümumi siyahıya</a> bax.</p>' . implode('', array_map('item', $x['codes'])) . '</div>', 1, searchbox());
}
function v_pick(string $c): void { // kodun mənası markadan asılıdır: əvvəl markanı seçdir
  page("$c xəta kodu", $c, 'Bu kodun mənası markadan asılıdır. Maşının markasını seç.', '<div class="w c">' . implode('', array_map('item', brand_codes($c))) . '<p class="mut" style="margin-top:16px">Markan siyahıda yoxdursa, bu mənalar sənin maşınına aid deyil. Ustaya həm kodu, həm markanı de.</p></div>', 1, searchbox());
}
function v_lamps(): void {
  $all = lamps(); uasort($all, fn($a, $b) => strpos('rygi', $a['level']) <=> strpos('rygi', $b['level']));
  $b = '<div class="w c">'; foreach (['red' => 'Qırmızı: dayan və bax', 'amber' => 'Sarı: yoxlat', 'green' => 'Yaşıl və mavi: məlumat'] as $c => $t) {
    $b .= "<h2>$t</h2><div class=\"g\">"; foreach ($all as $x) if ($x['color'] === $c || ($c === 'green' && $x['color'] === 'blue')) $b .= "<a class=\"l {$x['color']}\" href=\"{$x['url']}\">" . icon($x['icon'], 34) . '<span>' . h(str_replace(' (hibrid, elektromobil)', '', $x['title'])) . '</span></a>'; $b .= '</div>'; }
  page('Panel lampaları', 'Hansı lampa yanır?', count($all) . ' lampa. Rənginə görə tap, üstünə bas.', $b . '<p class="mut" style="margin-top:16px">İşarənin şəkli və rəngi maşından maşına fərqlənə bilər. Tapmasan, axtarışda sözlə yaz.</p></div>', 2, searchbox());
}
function v_symptoms(): void { 
  $b = $g = ''; foreach (symptoms() as $x) { if ($x['group'] !== $g) $b .= '<h2>' . h($g = $x['group']) . '</h2>'; $b .= item($x); }
  page('Maşının əlamətləri', 'Maşın özünü necə aparır?', count(symptoms()) . ' əlamət. Uyğun gələni seç və ya öz sözünlə yaz.', '<div class="w c">' . $b . '</div>', 3, searchbox());
 }
function v_vin(?string $raw = null): void {
  $v = vin_clean((string)$raw); $err = $raw === null ? null : vin_error($v);
  $form = '<form method="post" action="/vin"><label for="vin">VIN kod</label><input id="vin" name="vin" value="' . ($raw !== null ? h(mb_substr($v, 0, 30)) : '') . '" maxlength="30" required autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="17 simvol">' . ($err ? '<p class="err" role="alert">' . h($err) . '</p>' : '') . '<button class="btn k">Yoxla</button></form>';
  $priv = '<p class="mut" style="margin-top:14px">VIN-i bazamızda saxlamırıq. Yalnız məlumatı tapmaq üçün ABŞ-ın rəsmi VIN bazasına (NHTSA) göndəririk. Məlumat ən çox ABŞ bazarı maşınları üçün çıxır.</p>';
  if ($raw === null || $err) {
    if ($err) http_response_code(422);
    page('VIN kod yoxlama', 'VIN kodu yoxla', 'Maşının markasını, mühərrikini, zavod qüsurlarını və geri çağırışlarını öyrən.', '<div class="w c">' . $form . $priv . '<h2>VIN haradadır?</h2><ul><li>Texpasportda</li><li>Ön şüşənin aşağı küncündə, sürücü tərəfdə</li><li>Sürücü qapısının dirəyindəki etiketdə</li></ul><h2>Nə çıxmır?</h2><p>Qəza tarixçəsi, yürüş, sahibi və cərimələr. Bu məlumat VIN-in özündə yoxdur.</p></div>'); return;
  }
  $api = vin_fetch($v); $i = vin_info($v, $api, (int)date('Y') + 1); $b = '<div class="w c">';
  if ($i['warn']) $b .= '<div class="q sp"><b>VIN-i bir də yoxla.</b> Yoxlama rəqəmi uyğun gəlmir, bir simvol səhv yazıla bilər.</div>';
  if (!$i['rows']) $b .= '<div class="q sp">Bu VIN haqqında məlumat tapılmadı. Simvolları texpasportla tutuşdur.</div>';
  foreach ($i['rows'] as $k => $x) $b .= '<div class="s"><span>' . $k . '</span><b>' . h($x) . '</b></div>';
  if ($api && $i['known']) foreach (array_combine(['Daha çox texniki məlumat', 'Airbag və təhlükəsizlik sistemləri'], vin_more($api)) as $t => $rows) if ($rows) {
    $b .= "<details><summary><span><b>$t</b></span></summary>"; foreach ($rows as $k => $x) $b .= '<div class="s"><span>' . $k . '</span><b class="rt">' . h($x) . '</b></div>'; $b .= '</details>';
  }
  if ($api === null) $b .= '<p class="mut" style="margin-top:14px">Rəsmi baza indi cavab vermir, yalnız VIN-in özündən oxunanlar göstərilir. Bir azdan yenidən yoxla.</p>';
  elseif (!$i['known']) $b .= '<p class="mut" style="margin-top:14px">Rəsmi baza əsasən ABŞ bazarı üçün buraxılan maşınları tanıyır, buna görə bu maşın haqqında az məlumat var. Qalanını texpasportdan bax.</p>';
  if ($api && $i['known'] && $i['sure']) $b .= vin_past(vin_history((string)$api['Make'], $i['model'], $i['year']), "{$i['make']} {$i['model']} {$i['year']}");
  if ($i['make']) {
    $b .= $i['slug'] ? '<a class="btn k" href="/marka/' . $i['slug'] . '">' . h(brands()[$i['slug']]['name']) . ' xəta kodları</a>' : '<p class="mut" style="margin-top:14px">Bu marka üçün ayrıca kod siyahısı hələ yoxdur. P0 ilə başlayan kodlar bütün markalarda eynidir.</p><a class="btn k" href="/kod">Ümumi xəta kodları</a>';
    $b .= '<a class="btn" href="/masinim?' . h(http_build_query(['marka' => $i['make'], 'model' => $i['known'] ? $i['model'] : '', 'il' => $i['sure'] ? $i['year'] : ''])) . '">Maşınım kimi yadda saxla</a>';
  }
  page('VIN nəticəsi', trim($i['make'] . ' ' . ($i['known'] ? $i['model'] : '')) ?: 'VIN nəticəsi', $v, $b . '<h2>Başqa VIN</h2>' . str_replace('value="' . h($v) . '"', 'value=""', $form) . $priv . '</div>');
}
function vin_past(array $x, string $name): string {
  $b = '<h2>İstehsalçının geri çağırışları</h2>';
  if ($x['r'] === null) $b .= '<p class="mut">Geri çağırış bazası indi cavab vermir. Bir azdan yenidən yoxla.</p>';
  elseif (!$x['r']) $b .= '<p>' . h($name) . ' üçün siyahıda heç nə tapılmadı. Bu, çağırışın olmadığını tam təsdiqləmir.</p>';
  else {
    $b .= '<p>Zavod qüsuru tapılıb və istehsalçı pulsuz düzəltməyi öz üzərinə götürüb. Siyahı <b>' . h($name) . '</b> üçündür, sənin maşınına aid olmaya və ya artıq düzəldilmiş ola bilər.</p>';
    foreach ($x['r'] as $r) $b .= '<div class="s"><span><b>' . $r['t'] . '</b><small>' . $r['d'] . '</small>' . ($r['stop'] ? '<small class="err">İstehsalçı təmirə qədər sürməməyi tələb edib. Dərhal yoxlat.</small>' : '') . ($r['out'] ? '<small class="err">Yanğın riski: təmirə qədər evdən və qarajdan kənarda saxla.</small>' : '') . '<small class="mut">' . h(implode(', ', $r['n'])) . '</small></span></div>';
    $b .= '<p class="mut" style="margin-top:14px">Rəsmi servisə VIN-i və kampaniya nömrəsini de. ABŞ bazarı maşınını <a href="https://www.nhtsa.gov/recalls" rel="noopener noreferrer">NHTSA saytında VIN ilə</a> də yoxlamaq olar (ingiliscə).</p>';
  }
  if (($x['c']['n'] ?? 0) >= 10) {
    $b .= '<h2>Sürücülər nədən şikayət edib?</h2><p>ABŞ-da ' . h($name) . ' haqqında ' . num($x['c']['n']) . ' şikayət yazılıb. Ən çox bunlardan:</p>';
    foreach ($x['c']['top'] as $t => $n) $b .= '<div class="s"><span>' . $t . '</span><b>' . num($n) . '</b></div>';
    $b .= '<p class="mut" style="margin-top:14px">Bunlar sürücülərin yoxlanmamış yazılarıdır. Bir şikayət bir neçə hissəyə aid ola bilər, çox satılan modeldə say da çox olur.</p>';
  }
  return $b;
}
function v_car_vin(?array $c): void { // VIN nəticəsindən gələn marka, model və illə doldurulmuş forma
  $g = fn($k) => is_string($_GET[$k] ?? null) ? mb_substr(trim(mb_scrub($_GET[$k])), 0, 40) : '';
  $n = ['make' => $g('marka'), 'model' => $g('model'), 'year' => $g('il')];
  $same = $c && strcasecmp($c['make'], $n['make']) === 0 && ($n['model'] === '' || strcasecmp($c['model'], $n['model']) === 0);
  if ($same) $n = array_filter($n, fn($x) => $x !== '') + ['km' => km_now($c, date('Y-m-d'))] + $c; else $n += ['oil_int' => 8000, 'monthly' => 1000];
  v_car($same ? $c : null, true, [], $n, $c && !$same ? "Bu, {$c['make']} {$c['model']} ilə yanaşı ayrıca maşın kimi əlavə olunacaq." : '');
}
function v_search(string $s): void {
  if (vin_like($s)) { header('Cache-Control: no-store'); if (allow(200)) v_vin($s); else v_msg(429, 'Çox sorğu', 'Bu gün üçün limit dolub, sabah yenidən yoxla.'); return; }
  $c = code_in($s); if ($c && (isset(codes()[$c]) || brand_codes($c))) { header("Location: /kod/$c", true, 302); return; }
  $r = $c ? [] : search($s); $b = '<div class="w c">';
  if (!$r) {
    if ($s !== '' && allow(200)) { $k = mb_substr(mb_strtolower($c ?? $s), 0, 60); q('INSERT IGNORE INTO misses (term,n) VALUES (?,0)', [$k]); q('UPDATE misses SET n=n+1 WHERE term=?', [$k]); }
    $b .= '<div class="q">' . ($c ? "<b>$c</b> hələ bazamızda yoxdur. " . ($c[1] === '1' || $c[1] === '3' ? 'Bu kodun mənası markadan asılı ola bilər, ustaya maşının markasını da de.' : 'Kodu yazıb ustaya göstər.') : 'Heç nə tapılmadı. Başqa sözlə yaz və ya bölmələrdən seç.') . '</div><div class="row"><a class="btn" href="/lampa">Lampalar</a><a class="btn" href="/elamet">Əlamətlər</a></div>';
  } else $b .= implode('', array_map('item', $r));
  page('Axtarış', 'Axtarış', $r ? count($r) . ' uyğun nəticə' : '', $b . '</div>', -1, searchbox($s));
}
function meter(string $t, string $r, float $p, string $s, bool $late = false): string { $p = max(0, min(100, $p)); return '<div class="m' . ($late ? ' late' : '') . '"><div><span>' . $t . '</span><span>' . h($r) . '</span></div><div class="t"><u style="width:' . round($p) . '%"></u></div><span class="mut">' . h($s) . '</span></div>'; }
function v_car(?array $c, bool $edit, array $err = [], array $in = [], string $warn = ''): void {
  $today = date('Y-m-d');
  if (!$c || $edit) {
    $v = $in ?: ($c ?: ['oil_int' => 8000, 'monthly' => 1000]);
    if ($c && !$in) $v['km'] = km_now($c, $today);
    $f = fn($n, $l, $t, $x = '', $hint = '') => "<label for=\"f-$n\">$l</label><input id=\"f-$n\" name=\"$n\" type=\"$t\" value=\"" . h($v[$n] ?? '') . "\" $x>" . (isset($err[$n]) ? '<p class="err">' . $err[$n] . '</p>' : ($hint ? "<p class=\"mut\">$hint</p>" : ''));
    $k = 'inputmode="numeric" min="0" max="2000000"';
    $b = '<div class="w c">' . ($warn ? '<div class="q">' . h($warn) . '</div>' : '') . '<form method="post" action="/masinim">' . (!$c && me() ? '<input type="hidden" name="yeni" value="1">' : '') . $f('make', 'Marka', 'text', 'required maxlength="40" placeholder="Chevrolet"') . $f('model', 'Model', 'text', 'required maxlength="40" placeholder="Malibu"') . $f('year', 'Buraxılış ili', 'number', 'required inputmode="numeric" min="1950" max="' . (date('Y') + 1) . '"') . $f('km', 'İndiki yürüş, km', 'number', "required $k") . $f('monthly', 'Ayda təxminən neçə km sürürsən?', 'number', 'required inputmode="numeric" min="0" max="30000"', 'Yağ vaxtını yürüşü hər gün yazmadan hesablamaq üçündür.')
      . $f('oil_km', 'Yağ axırıncı dəfə neçə km-də dəyişilib?', 'number', $k, 'Bilmirsənsə, boş saxla.') . $f('oil_int', 'Yağ neçə km-dən bir dəyişilir?', 'number', 'inputmode="numeric" min="1000" max="40000"', 'Maşının kitabçasına və yağın növünə bax.') . $f('ins', 'Sığorta nə vaxt bitir?', 'date') . $f('insp', 'Növbəti texniki baxış', 'date') . '<button class="btn k">Yadda saxla</button>' . ($c || me() ? '<a class="btn" href="/masinim">İmtina</a>' : '') . '</form><p class="mut">Ad, telefon və dövlət nömrəsi istəmirik.</p></div>';
    page('Mənim maşınım', $c ? 'Məlumatı düzəlt' : 'Maşınını əlavə et', $c ? '' : 'Yağ, sığorta və texniki baxış vaxtını xatırladaq.', $b, 4); return;
  }
  $now = km_now($c, $today); $me = me(); $b = '<div class="w c">' . car_switch($c);
  if ($c['oil_int']) { $at = $c['oil_km'] + $c['oil_int']; $l = $at - $now; $b .= meter('Yağ dəyişmə', $l > 0 ? 'təxminən ' . num($l) . ' km qalıb' : 'Vaxtı çatıb', 100 * ($now - $c['oil_km']) / $c['oil_int'], 'Növbəti: ' . num($at) . ' km', $l <= 500); }
  foreach (['ins' => ['Sığorta', 'Bitir'], 'insp' => ['Texniki baxış', 'Vaxtı']] as $k => [$t, $w]) if (($l = days_to($c[$k], $today)) !== null) $b .= meter($t, $l > 0 ? "$l gün qalıb" : ($l ? 'Vaxtı keçib' : 'Bu gün'), 100 * (365 - $l) / 365, "$w: " . date('d.m.Y', strtotime($c[$k])), $l <= 7);
  foreach (rems((int)$c['id']) as $r) { [$t, $l] = rem_left($r, $c, $today); if ($l) $b .= '<div class="s"><span><b>' . h(rem_title($r)) . '</b><small class="err">' . $t . '</small></span></div>'; }
  if (!$c['oil_int'] && !$c['ins'] && !$c['insp']) $b .= '<div class="q">Hələ heç bir vaxt yazmamısan. Yağ, sığorta və ya texniki baxışı əlavə et.</div>';
  $bot = setting('bot'); [, $pub] = vapid();
  $b .= '<a class="btn" href="/masinim?duzelt=1">Yürüşü və tarixləri yenilə</a><div class="row"><a class="btn" href="/xatirlat">Xatırlatmalar</a><a class="btn" href="/xerc">Xərclər</a></div><div class="row"><a class="btn" href="/servis">Servis kitabçası</a><a class="btn" href="/masinim?yeni=1">Maşın əlavə et</a></div>' . wx_box($me) . '<h2 id="bildiris">Bildirişlər</h2><p>Sənədlər üçün 30, 7, 1 gün qalmış və axırıncı gün, yağ üçün 500 km qalmış və vaxtı çatanda yazırıq.</p>';
  $b .= $me['chat_id'] ? '<div class="q">Telegram qoşulub.</div>' : ($bot ? '<a class="btn k" href="https://t.me/' . h($bot) . '?start=' . $me['tg_code'] . '">Telegram-a qoş</a>' : '<p class="mut">Telegram xatırlatması tezliklə açılacaq.</p>');
  $b .= '<button class="btn" id="push" type="button" data-key="' . $pub . '">Brauzer bildirişini aç</button><p class="mut" id="push-st" role="status"></p><form method="post" action="/masinim/sil" id="del"><button class="lnk">' . (count(cars($me)) > 1 ? 'Bu maşını sil' : 'Maşın məlumatımı sil') . '</button></form></div>';
  page('Mənim maşınım', "{$c['make']} {$c['model']}", "{$c['year']} · təxminən " . num($now) . ' km', $b, 4);
}
function v_about(string $src, bool $ok): void {
  $b = '<div class="w c"><h2>Vacib qeyd</h2><div class="q">Buradakı məlumat ilkin istiqamətdir və ustanın baxışını əvəz etmir. Əyləc, yağ təzyiqi və qızma problemində sürməyə davam etmə. Yanğın və ya xəsarət olarsa, 112-yə zəng et.</div><h2>Məxfilik</h2><p>Kodlara, lampalara və əlamətlərə baxmaq üçün qeydiyyat lazım deyil. Maşın əlavə etsən, yazdığın məlumat yalnız hesablama və xatırlatma üçün saxlanılır, istənilən vaxt silə bilərsən. Xərc dəftərindəki qeydlər də belədir, maşını siləndə onlar da silinir. Telegram qoşsan, çatının nömrəsi saxlanılır. Hava xəbərdarlığı üçün yalnız seçdiyin şəhəri saxlayırıq.</p><p>“Yerimi göndər” və “Harada saxladım?” yerini bizə göndərmir, telefonda qalır. “Sürüş” də yerini telefonda hesablayır, bizə yalnız “Burada kamera var” basanda həmin nöqtə, istiqamət və hədd gəlir. Kamera xəritəsini açanda fon şəkilləri OpenStreetMap serverindən yüklənir, həmin server baxdığın ərazini və IP ünvanını görür. Yol çəkəndə başlanğıc və son nöqtə, ünvan axtaranda yazdığın söz serverimizdən OpenStreetMap əsaslı xidmətlərə gedir, IP ünvanın getmir. Yolu saxlamırıq, axtarılan sözün nəticəsi 30 gün qalır, amma kimin axtardığı yazılmır. Bir nəfərin bir səsi sayılsın deyə brauzerdə təsadüfi nömrə saxlanılır. Servis kitabçasının linkini yalnız sən yaradanda açılır və istənilən vaxt bağlanır.</p><p>VIN yoxlayanda onu bazamızda saxlamırıq. Yalnız məlumatı tapmaq üçün ABŞ-ın rəsmi VIN bazasına (NHTSA) göndəririk.</p><p>Ziyarətçi sayını bilmək və təkrar səsin qarşısını almaq üçün IP ünvanının özünü yox, ondan hesablanan şifrəli izi saxlayırıq. Tapılmayan axtarış sözləri də yadda qalır ki, çatışmayan kodları əlavə edək.</p><h2 id="sehv">Səhv tapdın?</h2>';
  $b .= $ok ? '<div class="q" role="status">Təşəkkür edirik, baxacağıq.</div>' : '<form method="post" action="/haqqinda"><label for="r-page">Hansı kod və ya səhifə?</label><input id="r-page" name="page" maxlength="80" value="' . h($src) . '"><label for="r-msg">Nə səhvdir?</label><textarea id="r-msg" name="msg" rows="4" maxlength="1000" required></textarea><label for="r-c">Əlaqə (istəyə bağlı)</label><input id="r-c" name="contact" maxlength="80"><input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><button class="btn k">Göndər</button></form>';
  page('Haqqında', 'UstaKod haqqında', 'Maşın problemlərini sadə Azərbaycan dilində izah edirik.', $b . '</div>');
}
function v_msg(int $st, string $t, string $m): void { http_response_code($st); page($t, $t, '', '<div class="w c"><div class="q">' . h($m) . '</div><a class="btn" href="/">Ana səhifə</a></div>'); }
function v_connect(string $err = ''): void {
  page('Botu qoş', 'Telegram botunu qoş', '@BotFather-in verdiyi tokeni yapışdır.', '<div class="w c"><form method="post"><label for="t-tok">Token</label><input id="t-tok" name="token" type="password" autocomplete="off" required maxlength="100">' . ($err ? '<p class="err" role="alert">' . h($err) . '</p>' : '') . '<button class="btn k">Qoş</button></form><p class="mut" style="margin-top:14px">Link birdəfəlikdir, bot qoşulandan sonra bağlanır.</p></div>');
}
function v_report(): void {
  $n = fn($s, $a = []) => (int)q($s, $a)->fetchColumn(); $m = date('Y-m-d', strtotime('-30 days')); $y = $n('SELECT COUNT(*) FROM votes WHERE yes=1'); $v = $n('SELECT COUNT(*) FROM votes');
  $b = '<div class="w c">'; foreach (['Son 30 gün, gündəlik ziyarətlərin cəmi' => $n('SELECT COUNT(*) FROM visits WHERE day>=?', [$m]), 'Bu gün' => $n('SELECT COUNT(*) FROM visits WHERE day=?', [date('Y-m-d')]), '“Kömək etdi” cavabı' => $v ? round(100 * $y / $v) . "% hə ($v səs)" : 'səs yoxdur', 'Maşın əlavə edən' => $n('SELECT COUNT(*) FROM cars'), 'Telegram qoşan' => $n('SELECT COUNT(*) FROM cars WHERE chat_id IS NOT NULL'), 'Brauzer bildirişi açan' => $n('SELECT COUNT(DISTINCT car_id) FROM push')] as $t => $x) $b .= "<div class=\"s\"><span>$t</span><b>$x</b></div>";
  $b .= '<h2>Tapılmayan axtarışlar</h2>'; foreach (q('SELECT * FROM misses ORDER BY n DESC LIMIT 40')->fetchAll() as $r) $b .= '<div class="s"><span>' . h($r['term']) . "</span><b>{$r['n']}</b></div>";
  $b .= '<h2>Səhv bildirişləri</h2>'; foreach (q('SELECT * FROM reports ORDER BY id DESC LIMIT 50')->fetchAll() as $r) $b .= '<div class="q sp"><b>' . h($r['page']) . '</b> ' . h($r['created']) . '<br>' . nl2br(h($r['msg'])) . '<br>' . h($r['contact']) . '</div>';
  page('Hesabat', 'Hesabat', '', $b . '</div>');
}
