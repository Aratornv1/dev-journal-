<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

/**
 * A language an article can be written in.
 *
 * @property string $code
 * @property string $name
 */
#[Table('locales', key: 'code', keyType: 'string', incrementing: false)]
#[WithoutTimestamps]
class Locale extends Model {}
