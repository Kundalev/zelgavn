<?php

namespace App\Exceptions;

use Exception;

/**
 * Class GeneralException
 */
class FakeJsonException extends Exception
{

	public function render()
	{
		return response()->json([
			'result' => 1,
			'message' => 'Сообщение отправлено',
		]);
	}

}