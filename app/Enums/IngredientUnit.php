<?php

namespace App\Enums;

enum IngredientUnit: string
{
    case PIECE = 'шт';
    case KILOGRAM = 'кг';
    case LITER = 'л';
    case MILLIGRAM = 'мг';
    case TABLESPOON = 'ст.л';
}
