<?php
// Define an array of form fields with name, type, and label
$form_fields = array(
  array("name" => "name", "type" => "text", "label" => "Name"),
  array("name" => "email", "type" => "email", "label" => "Email"),
  array("name" => "message", "type" => "textarea", "label" => "Message"),
  array("name" => "submit", "type" => "submit", "label" => "Send")
);

// Define a function to generate a form field
function generate_form_field($field) {
  // Extract the name, type, and label from the field array
  $name = $field["name"];
  $type = $field["type"];
  $label = $field["label"];

  // Start a string to store the HTML output
  $output = "";

  // Add a label element with the name as the for attribute
  $output .= "<label for='$name'>$label</label>";

  // Check the type of the field
  if ($type == "textarea") {
    // If it is a textarea, add a textarea element with the name as the name attribute
    $output .= "<textarea name='$name'></textarea>";
  } else {
    // Otherwise, add an input element with the name and type as the name and type attributes
    $output .= "<input name='$name' type='$type'>";
  }

  // Return the output string
  return $output;
}

// Define a function to generate a form
function generate_form($fields) {
  // Start a string to store the HTML output
  $output = "";

  // Add a form element with the method as post and the action as another PHP file
  $output .= "<form method='post' action='another_form.php'>";

  // Loop through the fields array
  foreach ($fields as $field) {
    // Generate a form field for each field and append it to the output string
    $output .= generate_form_field($field);
  }

  // Close the form element
  $output .= "</form>";

  // Return the output string
  return $output;
}

// Call the generate_form function with the form_fields array and echo the result
echo generate_form($form_fields);
?>
