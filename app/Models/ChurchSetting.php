<?php

namespace App\Models;

class ChurchSetting extends BaseModel
{
    public static function current(): self
    {
        return self::first() ?? self::create([
            'venue_address' => 'Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin',
            'directions_url' => 'https://maps.google.com/?q=Olaa+Father+Street+Jooro+Asaa+Dam+Road+Ilorin',
            'pastor_name' => 'Prophet Julius Aransola',
            'pastor_role' => 'Lead pastor',
        ]);
    }
}
