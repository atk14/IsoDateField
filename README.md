IsoDateField
============

[![Tests](https://github.com/atk14/IsoDateField/actions/workflows/tests.yml/badge.svg)](https://github.com/atk14/IsoDateField/actions/workflows/tests.yml)

A form field validating that a value is a date in ISO format (`YYYY-mm-dd`). It is intended to be used in ATK14 Forms, typically for validating parameters of an API function.

It uses [atk14/dates](https://github.com/atk14/Dates) to parse and compare dates.

Basic usage
-----------

In a form validating parameters of an API function:

    <?php
    // file: app/forms/api/orders/create_order_form.php
    class CreateOrderForm extends ApplicationForm {

      function set_up(){
        $this->add_field("customer_id", new IntegerField([
          "required" => true
        ]));

        // other fields...

        $this->add_field("delivery_date", new IsoDateField([
          "required" => true
        ]));
      }
    }

Validating the API request params against the form:

    <?php
    // file: app/api_functions/orders/create_order.php
    $form = new CreateOrderForm(["data" => $params]);
    if(!$form->is_valid()){
      return $this->apiError($form->get_errors());
    }

    $delivery_date = $form->cleaned_data["delivery_date"]; // e.g. "2026-12-24"

The cleaned value is a normalized ISO date string (`YYYY-mm-dd`), regardless of whether the input contained a time part or a different (but still unambiguous) separator.

Special cases
-------------

It's possible to restrict the accepted range with `min_date` and `max_date`.

    $this->add_field("delivery_date", new IsoDateField([
      "min_date" => "2026-01-01",
      "max_date" => "2027-01-01"
    ]));

Installation
------------

Just use the Composer:

    cd path/to/your/atk14/project/
    composer require atk14/iso-date-field

    ln -s ../../vendor/atk14/iso-date-field/src/app/fields/iso_date_field.php app/fields/iso_date_field.php

License
-------

IsoDateField is free software distributed [under the terms of the MIT license](http://www.opensource.org/licenses/mit-license)
