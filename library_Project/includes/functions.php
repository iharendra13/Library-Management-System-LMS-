<?php
function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatDate($date) {
    if (empty($date)) return '';
    $dt = DateTime::createFromFormat('d/m/Y', $date);
    return $dt ? $dt->format('M d, Y') : $date;
}

function calculateFine($returnDate) {
    if (empty($returnDate)) return 0;
    
    $today = new DateTime();
    $return = DateTime::createFromFormat('d/m/Y', $returnDate);
    
    if (!$return) return 0;
    
    if ($return < $today) {
        $diff = $today->diff($return);
        $daysOverdue = $diff->days;
        return $daysOverdue * 10; // $10 per day
    }
    
    return 0;
}

function showAlert($message, $type = 'info') {
    $alertClass = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $class = $alertClass[$type] ?? 'alert-info';
    return "<div class='alert {$class} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
                    <span aria-hidden='true'>&times;</span>
                </button>
            </div>";
}

