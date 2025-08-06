<?php
// function encodeFullBase64($input) {
    
//     $base64Encoded = base64_encode($input);
    
   
//     $rot13Encoded = str_rot13($base64Encoded);
    
//     return $rot13Encoded;
// }

// function decodeFullBase64($encoded) {
 
//     $base64Decoded = str_rot13($encoded);
    
    
//     $originalString = base64_decode($base64Decoded);
    
//     return $originalString;
//  }

function encodeFullBase64($input) {
    // Convert binary data to hexadecimal representation
    $hexEncoded = bin2hex($input);
    
    // Reverse the string
    $reversedHex = strrev($hexEncoded);
    
    return $reversedHex;
}

function decodeFullBase64($encoded) {
    // Reverse the string back to the original hex representation
    $reversedHex = strrev($encoded);
    
    // Convert hexadecimal representation to binary data
    $originalString = hex2bin($reversedHex);
    
    return $originalString;
}