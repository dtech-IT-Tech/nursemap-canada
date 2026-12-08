<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit;
}
function field(string $key): string {
    return trim(str_replace(["\r", "\n"], ' ', (string)($_POST[$key] ?? '')));
}
function safe_value($value): string {
    if (!is_scalar($value)) return '';
    return trim(str_replace(["\r", "\n"], ' ', (string)$value));
}
$required = ['full_name','email','phone','date_of_birth','country_of_residence','nationality','preferred_contact'];
foreach ($required as $key) {
    if (field($key) === '') { http_response_code(400); exit('Please complete all required personal information fields.'); }
}
if (!filter_var(field('email'), FILTER_VALIDATE_EMAIL)) {
    http_response_code(400); exit('Please enter a valid email address.');
}
if (empty($_POST['privacy_consent'])) {
    http_response_code(400); exit('Please confirm the consent statement.');
}

$lines = [
    'New NurseMap Canada Applicant Submission',
    '',
    'PERSONAL INFORMATION',
    'Full Name: ' . field('full_name'),
    'Email Address: ' . field('email'),
    'Phone Number / WhatsApp: ' . field('phone'),
    'Date of Birth: ' . field('date_of_birth'),
    'Country of Residence: ' . field('country_of_residence'),
    'Nationality: ' . field('nationality'),
    'Preferred Method of Contact: ' . field('preferred_contact'),
    '',
    'EDUCATION HISTORY'
];
$education = $_POST['education'] ?? [];
if (is_array($education)) {
    foreach (array_slice($education, 0, 3) as $i => $entry) {
        if (!is_array($entry)) continue;
        $values = array_map('safe_value', $entry);
        if (count(array_filter($values, fn($v) => $v !== '')) === 0) continue;
        $lines[] = 'Qualification ' . ($i + 1);
        $lines[] = 'Name of School: ' . ($values['school'] ?? '');
        $lines[] = 'Address: ' . ($values['address'] ?? '');
        $lines[] = 'Country of Education: ' . ($values['country'] ?? '');
        $lines[] = 'Qualification: ' . ($values['qualification'] ?? '');
        $lines[] = 'Year of Graduation: ' . ($values['graduation_year'] ?? '');
        $lines[] = 'Start Date (DD/MM/YYYY): ' . ($values['start_day'] ?? '') . '/' . ($values['start_month'] ?? '') . '/' . ($values['start_year'] ?? '');
        $lines[] = 'End Date (DD/MM/YYYY): ' . ($values['end_day'] ?? '') . '/' . ($values['end_month'] ?? '') . '/' . ($values['end_year'] ?? '');
        $lines[] = '';
    }
}
$lines[] = 'WORK HISTORY';
$work = $_POST['work'] ?? [];
if (is_array($work)) {
    foreach (array_slice($work, 0, 4) as $i => $entry) {
        if (!is_array($entry)) continue;
        $values = array_map('safe_value', $entry);
        if (count(array_filter($values, fn($v) => $v !== '')) === 0) continue;
        $lines[] = 'Work Experience ' . ($i + 1);
        $lines[] = 'Name of Hospital / Employer: ' . ($values['hospital'] ?? '');
        $lines[] = 'Address: ' . ($values['address'] ?? '');
        $lines[] = 'Country: ' . ($values['country'] ?? '');
        $lines[] = 'Job Title / Position: ' . ($values['job_title'] ?? '');
        $lines[] = 'Start Date (DD/MM/YYYY): ' . ($values['start_day'] ?? '') . '/' . ($values['start_month'] ?? '') . '/' . ($values['start_year'] ?? '');
        $lines[] = 'End Date (DD/MM/YYYY): ' . ($values['end_day'] ?? '') . '/' . ($values['end_month'] ?? '') . '/' . ($values['end_year'] ?? '');
        $lines[] = '';
    }
}
$lines[] = 'Privacy Consent: Yes';
$to = 'admin@nursemapcanada.ca';
$subject = 'New NurseMap Canada Applicant Information';
$body = implode("\r\n", $lines);
$host = preg_replace('/[^a-zA-Z0-9.-]/', '', $_SERVER['HTTP_HOST'] ?? 'nursemapcanada.ca');
$headers = [
    'From: NurseMap Canada Website <no-reply@' . $host . '>',
    'Reply-To: ' . field('email'),
    'Content-Type: text/plain; charset=UTF-8'
];
if (mail($to, $subject, $body, implode("\r\n", $headers))) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Submission Received</title><link rel="stylesheet" href="css/style.css"></head><body><main class="nursemap-contact-page"><section class="intake-form-section"><div class="intake-form-wrapper"><h1>Thank You!</h1><p>Your information has been submitted successfully. The NurseMap Canada team will review it and contact you.</p><p><a href="contact.html">Return to Contact Page</a></p></div></section></main></body></html>';
} else {
    http_response_code(500);
    echo 'We could not send your information right now. Please try again later or contact NurseMap Canada directly.';
}
?>
