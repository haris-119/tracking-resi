<?php
function tracking_normalize_phone_number($phone)
{
    $digits = preg_replace('/[^0-9]/', '', (string) $phone);

    if (substr($digits, 0, 2) === '00') {
        $digits = substr($digits, 2);
    }

    if (substr($digits, 0, 1) === '0') {
        $digits = '62' . substr($digits, 1);
    }

    return $digits;
}

function tracking_valid_phone_number($phone)
{
    $phone = trim((string) $phone);
    $digits = tracking_normalize_phone_number($phone);

    return preg_match('/^\+?[0-9().\s-]+$/', $phone) === 1
        && strlen($digits) >= 8
        && strlen($digits) <= 15;
}

function tracking_resolve_customer_id(PDO $conn, $customerId)
{
    if ($customerId === '') {
        return null;
    }

    if (!is_string($customerId) || preg_match('/^[1-9][0-9]*$/', $customerId) !== 1) {
        return false;
    }

    $customerStmt = $conn->prepare(
        "SELECT id FROM users WHERE id = :id AND role = 'pelanggan' LIMIT 1"
    );
    $customerStmt->execute(array(':id' => (int) $customerId));

    return $customerStmt->fetchColumn() === false ? false : (int) $customerId;
}

function tracking_link_legacy_shipments(PDO $conn, $customerId, $phone)
{
    $normalizedPhone = tracking_normalize_phone_number($phone);
    $customers = $conn->query(
        "SELECT id, telepon FROM users WHERE role = 'pelanggan' AND telepon IS NOT NULL"
    )->fetchAll(PDO::FETCH_ASSOC);

    $matchingCustomerId = null;
    foreach ($customers as $customer) {
        if (tracking_normalize_phone_number($customer['telepon']) !== $normalizedPhone) {
            continue;
        }

        if ($matchingCustomerId !== null) {
            return;
        }

        $matchingCustomerId = (int) $customer['id'];
    }

    if ($matchingCustomerId !== (int) $customerId) {
        return;
    }

    $shipments = $conn->query(
        'SELECT id, telepon_pengirim FROM pengiriman
        WHERE pelanggan_id IS NULL AND customer_id IS NULL'
    )->fetchAll(PDO::FETCH_ASSOC);
    $linkShipment = $conn->prepare(
        'UPDATE pengiriman
        SET pelanggan_id = :pelanggan_id, customer_id = :customer_id
        WHERE id = :id AND pelanggan_id IS NULL AND customer_id IS NULL'
    );

    foreach ($shipments as $shipment) {
        if (tracking_normalize_phone_number($shipment['telepon_pengirim']) === $normalizedPhone) {
            $linkShipment->execute(array(
                ':pelanggan_id' => (int) $customerId,
                ':customer_id' => (int) $customerId,
                ':id' => (int) $shipment['id']
            ));
        }
    }
}
