<?php

function slug(string $text): ?string
{
    // Strip whitespace from the string
    $text = trim($text);
    if ($text === "") {
        // This is designed to return null for every "nothing string". This check ensures that CPU cycles aren't wasted and that nothing of value is being ran on useless data.
        return null;
    }

    // Make it lowercase
    $text = mb_strtolower($text);

    // Replace spaces and underscores with hyphens
    $text = str_replace(" ", "-", $text);
    $text = str_replace("_", "-", $text);

    // Remove everything except for letters, digits and hyphens
    $text = preg_replace("/[^\p{L}\p{N}-]+/u", "", $text);

    // Avoid multiple hyphens
    $text = preg_replace("/-+/", "-", $text);

    // Remove trailing hyphens
    $slug = trim($text, "-");

    // The data couldn't be converted to a slug
    if ($slug === "") {
        return null;
    }

    return $slug;
}
