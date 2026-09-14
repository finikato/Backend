<?php
function get_par($num)
{
    $shape = ($num >> 2) & 1;
    $color = ($num >> 1) & 1;
    $size = $num & 1;
    return [$shape, $color, $size];
}

function get_Shape($shape) {
    return $shape == 0 ? 'Круг' : 'Квадрат';
}

function get_Color($color) {
    return $color == 0 ? 'Красный' : 'Синий';
}

function get_Size($size) {
    return $size == 0 ? 'Маленький' : 'Большой';
}

function drawImage($shape, $color, $size) 
{
    $colorFigure = $color == 0 ? '#ff0000' : '#0066ff';
    $radius = $size == 0 ? 30 : 60;
    
    $svg = "<svg width='200' height='200' xmlns='http://www.w3.org/2000/svg'>";
    $svg .= "<rect width='200' height='200' fill='#f0f0f0'/>";
    
    if ($shape == 0) {
        $svg .= "<circle cx='100' cy='100' r='$radius' fill='$colorFigure' stroke='#282828' stroke-width='2'/>";
    } else {
        $x = 100 - $radius;
        $y = 100 - $radius;
        $size2 = $radius * 2;
        $svg .= "<rect x='$x' y='$y' width='$size2' height='$size2' fill='$colorFigure' stroke='#282828' stroke-width='2'/>";
    }
    
    $svg .= "</svg>";
    return $svg;
}
?>