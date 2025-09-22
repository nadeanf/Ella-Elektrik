<?php
class Form {
    private $form_code = "";

    public function __construct($action, $method) {
        $this->form_code .= "<form action='$action' method='$method'>\n";
    }

    public function addText($name, $label) {
        $this->form_code .= "<label>$label</label><br>
            <input type='text' name='$name' required><br><br>\n";
    }

    public function addPassword($name, $label) {
        $this->form_code .= "<label>$label</label><br>
            <input type='password' name='$name' required><br><br>\n";
    }

    public function addRadio($name, $options = []) {
        $this->form_code .= "<label>Pilih $name:</label><br>";
        foreach ($options as $val => $label) {
            $this->form_code .= "<input type='radio' name='$name' value='$val'> $label<br>";
        }
        $this->form_code .= "<br>";
    }

    public function addCheckbox($name, $options = []) {
        $this->form_code .= "<label>Pilih $name:</label><br>";
        foreach ($options as $val => $label) {
            $this->form_code .= "<input type='checkbox' name='{$name}[]' value='$val'> $label<br>";
        }
        $this->form_code .= "<br>";
    }

    public function addSelect($name, $options = []) {
        $this->form_code .= "<label>Pilih $name:</label><br>";
        $this->form_code .= "<select name='$name'>";
        foreach ($options as $val => $label) {
            $this->form_code .= "<option value='$val'>$label</option>";
        }
        $this->form_code .= "</select><br><br>";
    }

    public function addTextarea($name, $label) {
        $this->form_code .= "<label>$label</label><br>
            <textarea name='$name'></textarea><br><br>\n";
    }

    public function addSubmit($label) {
        $this->form_code .= "<button type='submit'>$label</button>\n";
    }

    public function getForm() {
        $this->form_code .= "</form>\n";
        return $this->form_code;
    }
}
?>
