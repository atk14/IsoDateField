<?php
class TcIsoDateField extends TcBase {

	function test(){
		$this->field = new IsoDateField();

		$value = $this->assertValid("2026-12-14");
		$this->assertEquals("2026-12-14",$value);

		$err_message = $this->assertInvalid("NONSENCE");
		$this->assertEquals("Ensure that this value is a valid date in ISO format (YYYY-mm-dd)",$err_message);
	}

	function test_min_date_and_max_date(){
		$this->field = new IsoDateField(array(
			"min_date" => "2026-01-01",
			"max_date" => "2026-12-31",
		));

		$value = $this->assertValid("2026-06-15");
		$this->assertEquals("2026-06-15",$value);

		$value = $this->assertValid("2026-01-01");
		$this->assertEquals("2026-01-01",$value);

		$value = $this->assertValid("2026-12-31");
		$this->assertEquals("2026-12-31",$value);

		$err_message = $this->assertInvalid("2025-12-31");
		$this->assertEquals("Date must not be older than 2026-01-01",$err_message);

		$err_message = $this->assertInvalid("2027-01-01");
		$this->assertEquals("Date must not be newer than 2026-12-31",$err_message);
	}
}
