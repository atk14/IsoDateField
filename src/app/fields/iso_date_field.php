<?php
class IsoDateField extends CharField{

	public $min_date;
	public $max_date;


	function __construct($options = array()){
		$options = array_merge(array(
			"null_empty_output" => true,
			"min_date" => null, // 2012-01-01
			"max_date" => null, // 2060-01-01
		),$options);

		$this->min_date = $options["min_date"];
		$this->max_date = $options["max_date"];

		parent::__construct($options);

		$this->update_messages(array(
			"min_date" => _("Date must not be older than %s"),
			"max_date" => _("Date must not be newer than %s"),
		));
	}

	function clean($value){
		list($err,$value) = parent::clean($value);
		if(isset($err) || !isset($value)){ return array($err,$value); }

		if(!$date = Date::ByDate($value)){
			return array(_("Ensure that this value is a valid date in ISO format (YYYY-mm-dd)"),null);
		}

		if($this->min_date && $date->isOlderThan($this->min_date)){
			return array(sprintf($this->messages["min_date"],$this->min_date),null);
		}

		if($this->max_date && $date->isNewerThan($this->max_date)){
			return array(sprintf($this->messages["max_date"],$this->max_date),null);
		}

		return array(null,$date->toString());
	}
}
