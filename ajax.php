<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
include "./function.php";
global $USER;

if ($_POST['event'] == 'application') {
    $html = '
    <table class="table table-bordered table-hover align-middle mt-3">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заявка</th>
                        <th>Дата</th>
                        <th>Маршрут</th>
                        <th>Сумма</th>
                        <th>Тип оплаты</th>
                    </tr>
                    </thead>
                    <tbody>
    ';
    foreach ($_POST['arApplication'] as $item) {
        foreach (getItemID($item) as $item) {
            $html .= '
            <tr>
              <td>' . $item['ID'] . '</td>
              <td>' . $item['TITLE'] . '</td>
              <td>' . $item['DATE'] . '</td>
              <td>' . $item['ROUTE'] . '</td>
              <td><input type="text" class="form-control input_sum" data-application="' . $item['ID'] . '" data-id="' . $_POST['inputID'] . '" placeholder="Введите сумму"></td>
              <td>
                <select class="form-select type_payment" data-application="' . $item['ID'] . '" data-id="' . $_POST['inputID'] . '">
                    <option selected>не выбрано</option>
                    <option value="pre">Предоплата</option>
                    <option value="part">Частичная оплата</option>
                    <option value="full">Полная оплата</option>
                </select>
              </td>
            </<tr>
        ';
        }
    }
    $html .= '</tbody></table>';
    echo $html;
}

if ($_POST['event'] == 'app_customer') {
    $arPaymentApp = [];
    foreach ($_POST['arAppID'] as $key => $item) {
        $arPaymentApp[] = [
            'ID' => $item,
            'SUM' => $_POST['arSumApp'][$key]
        ];
    }
    foreach ($arPaymentApp as $item) {
        echo updateCustomerElement(getDocument($item['ID'])[0]['CUSTOMER_ACC_ID'], $item['SUM'], $_POST['date'], $_POST['typePayment']);
    }
}

if ($_POST['event'] == 'app_carrier') {
    $arPaymentApp = [];
    foreach ($_POST['arAppID'] as $key => $item) {
        $arPaymentApp[] = [
            'ID' => $item,
            'SUM' => $_POST['arSumApp'][$key]
        ];
    }
    foreach ($arPaymentApp as $item) {
        echo updateCarrierElement(getDocument($item['ID'])[0]['CARRIER_ACC_ID'], $item['SUM'], $_POST['date'], $_POST['typePayment']);
    }
}

if($_POST['event'] == 'account') {
    $arApplication = [];
    foreach ($_POST['arAccount'] as $item) {
        $entityID = explode(':', $item)[0];
        $itemID = explode(':', $item)[1];
        $account = \Bitrix\Crm\Service\Container::getInstance()->getFactory($entityID)->getItem($itemID);
        $accountData = $account->getData();
        $document = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1090)->getItem($accountData['PARENT_ID_1090']);
        $documentData = $document->getData();
        $arApplication[] = $documentData['PARENT_ID_1058'];
    }
    $arApplication = array_unique($arApplication);
    $html = '
    <table class="table table-bordered table-hover align-middle mt-3">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заявка</th>
                        <th>Дата</th>
                        <th>Маршрут</th>
                        <th>Сумма</th>
                        <th>Тип оплаты</th>
                    </tr>
                    </thead>
                    <tbody>
    ';
    foreach ($arApplication as $item) {
        foreach (getItemID($item) as $item) {
            $html .= '
            <tr>
              <td>' . $item['ID'] . '</td>
              <td>' . $item['TITLE'] . '</td>
              <td>' . $item['DATE'] . '</td>
              <td>' . $item['ROUTE'] . '</td>
              <td><input type="text" class="form-control input_sum" data-application="' . $item['ID'] . '" data-id="' . $_POST['inputID'] . '" placeholder="Введите сумму"></td>
              <td>
                <select class="form-select type_payment" data-application="' . $item['ID'] . '" data-id="' . $_POST['inputID'] . '">
                    <option selected>не выбрано</option>
                    <option value="pre">Предоплата</option>
                    <option value="part">Частичная оплата</option>
                    <option value="full">Полная оплата</option>
                </select>
              </td>
            </<tr>
        ';
        }
    }
    $html .= '</tbody></table>';
    echo $html;
}

if($_POST['event'] == 'act') {
    $arApplication = [];
    foreach ($_POST['arAccount'] as $item) {
        $document = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1090)->getItem($item);
        $documentData = $document->getData();
        $arApplication[] = $documentData['PARENT_ID_1058'];
    }
    $arApplication = array_unique($arApplication);
    $html = '
    <table class="table table-bordered table-hover align-middle mt-3">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заявка</th>
                        <th>Дата</th>
                        <th>Маршрут</th>
                        <th>Сумма</th>
                        <th>Тип оплаты</th>
                    </tr>
                    </thead>
                    <tbody>
    ';
    foreach ($arApplication as $item) {
        foreach (getItemID($item) as $item) {
            $html .= '
            <tr>
              <td>' . $item['ID'] . '</td>
              <td>' . $item['TITLE'] . '</td>
              <td>' . $item['DATE'] . '</td>
              <td>' . $item['ROUTE'] . '</td>
              <td><input type="text" class="form-control input_sum" data-application="' . $item['ID'] . '" data-id="' . $_POST['inputID'] . '" placeholder="Введите сумму"></td>
                <td>
                <select class="form-select type_payment" data-application="' . $item['ID'] . '" data-id="' . $_POST['inputID'] . '">
                    <option selected>не выбрано</option>
                    <option value="pre">Предоплата</option>
                    <option value="part">Частичная оплата</option>
                    <option value="full">Полная оплата</option>
                </select>
              </td>
            </<tr>
        ';
        }
    }
    $html .= '</tbody></table>';
    echo $html;
}