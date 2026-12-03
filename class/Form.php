<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $attributes = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "file"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "attributes" => $attributes,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    private function attributes($attributes)
    {
        $html = "";
        foreach ($attributes as $name => $value) {
            if ($value === true) {
                $html .= " " . $this->e($name);
            } elseif ($value !== false && $value !== null) {
                $html .= " " . $this->e($name) . '="' . $this->e($value) . '"';
            }
        }
        return $html;
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" enctype="multipart/form-data">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            echo '<tr><td><label for="' . $name . '">' . $this->e($field["label"]) . '</label></td><td>';

            $attributes = $field["attributes"];
            $default = $attributes["value"] ?? "";
            unset($attributes["value"]);

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $name . '" name="' . $name . '"' . $this->attributes($attributes) . '>' . $this->e($default) . '</textarea>';
                    break;
                case "select":
                    echo '<select id="' . $name . '" name="' . $name . '"' . $this->attributes($attributes) . '>';
                    foreach ($field["options"] as $value => $label) {
                        $selected = ((string) $default === (string) $value) ? " selected" : "";
                        echo '<option value="' . $this->e($value) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $value => $label) {
                        $checked = ((string) $default === (string) $value) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($value) . '"' . $this->attributes($attributes) . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $defaults = is_array($default) ? $default : [$default];
                    foreach ($field["options"] as $value => $label) {
                        $checked = in_array((string) $value, array_map("strval", $defaults), true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($value) . '"' . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input id="' . $name . '" type="password" name="' . $name . '"' . $this->attributes($attributes) . '>';
                    break;
                case "file":
                    echo '<input id="' . $name . '" type="file" name="' . $name . '"' . $this->attributes($attributes) . '>';
                    break;
                default:
                    echo '<input id="' . $name . '" type="' . $this->e($field["type"]) . '" name="' . $name . '" value="' . $this->e($default) . '"' . $this->attributes($attributes) . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
