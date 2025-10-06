<?php
class  Input {
	static $errors = true;

	static function check($arr, $on = false) {
		if ($on === false) {
			$on = $_REQUEST;
		}
		foreach ($arr as $value) {	
			if (empty($on[$value])) {
				self::throwError('Data is missing', 900);
			}
		}
	}

	static function int($val) {
		$val = filter_var($val, FILTER_VALIDATE_INT);
		return $val;
	}

	static function str($val) {
		$val = trim(stripslashes(htmlspecialchars(strip_tags(str_replace(
            array(
                '(', ')'
            ),
            '',
            $val
        )), ENT_QUOTES)));
		return $val;
	}

	static function bool($val) {
		$val = filter_var($val, FILTER_VALIDATE_BOOLEAN);
		return $val;
	}

	static function email($val) {
		$val = filter_var($val, FILTER_VALIDATE_EMAIL);
		return $val;
	}

	static function url($val) {
		$val = filter_var($val, FILTER_VALIDATE_URL);
		return $val;
	}

	/**
	 * Validates a national ID against the pattern: XX-XXXX+LXXX
	 * Where X is a digit and L is a letter
	 * Example valid IDs: 12-3456A78, 98-7654B32, 45-123456C90
	 * 
	 * @param string $val The national ID to validate
	 * @return string|bool The validated national ID or false if invalid
	 */
	static function natId($val)
	{
		// Clean the input first
		$val = self::str($val);
		// Check against the pattern
		if (preg_match('/^\d{2}-\d{4,}[A-Za-z]\d{2}$/', $val)) {
			return $val;
		}

		return false;
	}

	static function throwError($error = 'Error In Processing', $errorCode = 0) {
		if (self::$errors === true) {
			throw new Exception($error, $errorCode);
		}
	}
}