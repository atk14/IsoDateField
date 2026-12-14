IsoDateField
============

[![Tests](https://github.com/atk14/IsoDateField/actions/workflows/tests.yml/badge.svg)](https://github.com/atk14/IsoDateField/actions/workflows/tests.yml)

A form field validating that a value is a date in ISO format (`YYYY-mm-dd`). It is intended to be used in ATK14 Forms, typically for validating parameters of an API function.

It uses [atk14/dates](https://github.com/atk14/Dates) to parse and compare dates.

Basic usage
-----------

In a form validating parameters of an API function:

    <?php
    // file: app/forms/api/orders/index_form.php
    class IndexForm extends OrdersForm {

      function set_up(){
        $this->add_field("date_from", new IsoDateField([
          "required" => false,
        ]));

        $this->add_field("date_to", new IsoDateField([
          "required" => false,
        ]));

        // other fields...
      }
    }

In the corresponding API controller:

    <?php
    // file: app/controllers/api/orders_controller.php
    class OrdersController extends ApiController {

      function index(){
        if(!$this->params->isEmpty() && ($d = $this->form->validate($this->params))){
          $orders = Order::FindAll([
            "conditions" => ["ordered_at::date BETWEEN :date_from AND :date_to"],
            "bind_ar" => [
              ":date_from" => $d["date_from"] ?: "1970-01-01",
              ":date_to" => $d["date_to"] ?: "2999-12-31",
            ],
          ]);

          // ...
        }
      }
    }

The cleaned value in `$d["date_from"]`/`$d["date_to"]` is a normalized ISO date string (`YYYY-mm-dd`), regardless of whether the input contained a time part or a different (but still unambiguous) separator.

Special cases
-------------

It's possible to restrict the accepted range with `min_date` and `max_date`.

    $this->add_field("date_from", new IsoDateField([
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
