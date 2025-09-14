<?php

namespace App\enums;

enum PermissionsEnum: string
{
    case ApproveVender = 'ApproveVender';
    case BuyProduct = 'BuyProduct';
    case SellProduct = 'SellProduct';
}
