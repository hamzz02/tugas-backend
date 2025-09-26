<?php
class Form {
    var $fields = array();
    var $action;
    var $submit = "Submit";
    var $jumField = 0;

    function __construct($action, $submit) {
        $this->action = $action;
        $this->submit = $submit;
    }

    function addField($name, $label, $type, $options = null, $required = false) {
        $this->fields[$this->jumField]['name'] = $name;
        $this->fields[$this->jumField]['label'] = $label;
        $this->fields[$this->jumField]['type'] = $type;
        $this->fields[$this->jumField]['options'] = $options;
        $this->fields[$this->jumField]['required'] = $required;
        $this->jumField++;
    }

    function displayForm() {
        echo "<form action='" . $this->action . "' method='POST'>";
        echo "<table width='100%'>";
        
        for ($i = 0; $i < $this->jumField; $i++) {
            $field = $this->fields[$i];
            $required_attr = $field['required'] ? 'required' : '';

            echo "<tr>";
            echo "<td align='right' style='vertical-align: top; padding-top: 10px;'>" . $field['label'] . ":</td>";
            echo "<td style='padding: 5px;'>";

            switch ($field['type']) {
                case 'text':
                case 'password':
                    echo "<input type='" . $field['type'] . "' name='" . $field['name'] . "' " . $required_attr . ">";
                    break;
                
                case 'number':
                    echo "<input type='number' name='" . $field['name'] . "' step='1000' " . $required_attr . ">";
                    break;

                case 'textarea':
                    echo "<textarea name='" . $field['name'] . "' rows='4' cols='50' " . $required_attr . "></textarea>";
                    break;

                case 'select':
                    echo "<select name='" . $field['name'] . "' " . $required_attr . ">";
                    foreach ($field['options'] as $option) {
                        echo "<option value='" . htmlspecialchars($option) . "'>" . htmlspecialchars($option) . "</option>";
                    }
                    echo "</select>";
                    break;

                case 'radio':
                    foreach ($field['options'] as $option) {
                        echo "<label style='display: block;'><input type='radio' name='" . $field['name'] . "' value='" . htmlspecialchars($option) . "' " . $required_attr . "> " . htmlspecialchars($option) . "</label>";
                    }
                    break;

                case 'checkbox':
                    foreach ($field['options'] as $option) {
                        // Nama field checkbox harus array (diakhiri dengan [])
                        echo "<label style='display: block;'><input type='checkbox' name='" . $field['name'] . "[]' value='" . htmlspecialchars($option) . "'> " . htmlspecialchars($option) . "</label>";
                    }
                    break;
            }
            echo "</td></tr>";
        }

        echo "<tr><td></td><td style='padding-top: 15px;'><input type='submit' name='submit' value='" . $this->submit . "'></td></tr>";
        echo "</table>";
        echo "</form>";
    }
}
?>