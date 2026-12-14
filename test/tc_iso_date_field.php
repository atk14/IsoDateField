<?php
class TcIsoDateField extends TcBase {

	function test(){
		$this->field = new IsoDateField();

		$value = $this->assertValid("2026-12-14");
		$this->assertEquals("2026-12-14",$value);

		$err_message = $this->assertInvalid("NONSENCE");
		$this->assertEquals("Ensure that this value is a valid date in ISO format (YYYY-mm-dd)",$err_message);
	}
}
