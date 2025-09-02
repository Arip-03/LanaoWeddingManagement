<?php
function sendVendorNotification($toEmail, $vendorName, $clientName, $weddingDate, $venue)
{
  $subject = "📩 New Booking Assigned to You!";
  $message = "
    Hi $vendorName,

    A new booking has been assigned to you by $clientName.

    Wedding Details:
     Date: $weddingDate
     Venue: $venue

    Please log in to your vendor dashboard to review the details.

    Thank you,
    Lanao Wedding System
  ";

  $headers = "From: no-reply@lanaowedding.com";


  mail($toEmail, $subject, $message, $headers);
}
