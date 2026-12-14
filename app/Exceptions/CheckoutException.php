<?php

namespace App\Exceptions;

use RuntimeException;

/** Dilempar saat keranjang/checkout tidak lolos validasi. Pesannya aman ditampilkan ke pengguna. */
class CheckoutException extends RuntimeException
{
}
