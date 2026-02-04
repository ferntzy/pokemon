<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Country
 *
 * @property string $cca3
 * @property string|null $cca2
 * @property string|null $name_common
 * @property string|null $name_official
 * @property string|null $capital
 * @property string|null $region
 * @property string|null $subregion
 * @property int|null $population
 * @property string|null $flag_png
 * @property string|null $flag_svg
 * @property bool|null $independent
 * @property bool|null $un_member
 * @property array|null $currencies
 * @property array|null $languages
 * @property array|null $timezones
 *
 * @method static \Illuminate\Database\Eloquent\Model|static updateOrCreate(array $attributes, array $values = [])
 * @mixin \Eloquent
 */
class Country extends Model
{

    protected $fillable = [
        'cca3',
        'cca2',
        'name_common',
        'name_official',
        'capital',
        'region',
        'subregion',
        'population',
        'area',
        'flag_png',
        'flag_svg',
        'independent',
        'un_member',
        'currencies',
        'languages',
        'timezones',
    ];

    // Optional: if you want to cast JSON fields properly
    protected $casts = [
        'currencies' => 'array',
        'languages'  => 'array',
        'timezones'  => 'array',
        'independent' => 'boolean',
        'un_member'   => 'boolean',
    ];

    // Optional: tell Laravel not to manage timestamps if you don't want them
    public $timestamps = false;
}
