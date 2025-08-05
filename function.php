<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
\Bitrix\Main\UI\Extension::load('ui.entity-selector');
\Bitrix\Main\UI\Extension::load("ui.buttons");
CModule::IncludeModule('bizproc');

function arrayFile($fileTmp)
{
    $uploadFile = file_get_contents($fileTmp);
    $data = preg_split("#\n\s*\n#Uis", $uploadFile);
    foreach ($data as $item) {
        $result[] = iconv('windows-1251//IGNORE', 'UTF-8//IGNORE', $item);
    }
    foreach ($result as $item) {
        $arRes[] = explode(PHP_EOL, $item);
    }

    unset($arRes[0]);
    unset($arRes[1]);
    $arRes = array_values($arRes);

    $result = [];
    foreach ($arRes as $key => $item) {
        $companyInn = str_replace(array("\r", "\n"), '', explode('ПолучательИНН=', $item[16])[1]);
        $companyName = str_replace(array("\r", "\n"), '', explode('Получатель=', $item[15])[1]);
        $companyName1 = str_replace(array("\r", "\n"), '', explode('Плательщик=', $item[6])[1]);
        $sum = str_replace(array("\r", "\n"), '', explode('Сумма=', $item[3])[1]);
        $purpose = '';
        if (str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[34])[1]) != '') {
            $purpose = str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[34])[1]);
        }
        if (str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[35])[1]) != '') {
            $purpose = str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[35])[1]);
        }

        $received = 0;
        $wOff = 0;
        if ($companyInn == 6161099591) {
            $received += floatval($sum);
        } elseif ($companyInn == 940200353596) {
            $received += floatval($sum);
        } else {
            $wOff += floatval($sum);
        }
        if (str_replace(array("\r", "\n"), '', explode('Дата=', $item[2])[1]) != '') {
            $result[] = [
                'NUMBER' => str_replace(array("\r", "\n"), '', explode('Номер=', $item[1])[1]),
                'DATE' => str_replace(array("\r", "\n"), '', explode('Дата=', $item[2])[1]),
                'RECEIVED' => number_format($received, 2, '.', ' ') . ' руб.',
                'W_OFF' => number_format($wOff, 2, '.', ' ') . ' руб.',
                'COMPANY' => $companyName,
                'PURPOSE' => $purpose,
                'COMPANY_1' => $companyName1
            ];
        }
    }

    return $result;
}

function arrayFile2($fileTmp)
{
    $uploadFile = file_get_contents($fileTmp);
    $data = preg_split("#\n\s*\n#Uis", $uploadFile);
    foreach ($data as $item) {
        $result[] = iconv('windows-1251//IGNORE', 'UTF-8//IGNORE', $item);
    }
    foreach ($result as $item) {
        $arRes[] = explode('СекцияДокумент=Платежное поручение', $item);
    }
    foreach ($arRes[0] as $item) {
        $arRes2[] = explode(PHP_EOL, $item);
    }

    unset($arRes2[0]);
    $arRes2 = array_values($arRes2);

    $result = [];
    foreach ($arRes2 as $key => $item) {
        $companyInn = str_replace(array("\r", "\n"), '', explode('ПолучательИНН=', $item[15])[1]);
        $sum = str_replace(array("\r", "\n"), '', explode('Сумма=', $item[3])[1]);
        $companyName = str_replace(array("\r", "\n"), '', explode('Получатель1=', $item[16])[1]);
        $companyName1 = str_replace(array("\r", "\n"), '', explode('Плательщик1=', $item[7])[1]);
        $purpose = '';
        if (str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[29])[1]) != '') {
            $purpose = str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[29])[1]);
        }
        if (str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[29])[1]) != '') {
            $purpose = str_replace(array("\r", "\n"), '', explode('НазначениеПлатежа=', $item[29])[1]);
        }

        $received = 0;
        $wOff = 0;
        if ($companyInn == 6161099591) {
            $received += floatval($sum);
        } elseif ($companyInn == 940200353596) {
            $received += floatval($sum);
        } else {
            $wOff += floatval($sum);
        }
        if (str_replace(array("\r", "\n"), '', explode('Дата=', $item[2])[1]) != '') {
            $result[] = [
                'NUMBER' => str_replace(array("\r", "\n"), '', explode('Номер=', $item[1])[1]),
                'DATE' => str_replace(array("\r", "\n"), '', explode('Дата=', $item[2])[1]),
                'RECEIVED' => number_format($received, 2, '.', ' ') . ' руб.',
                'W_OFF' => number_format($wOff, 2, '.', ' ') . ' руб.',
                'COMPANY' => $companyName,
                'PURPOSE' => $purpose,
                'COMPANY_1' => $companyName1
            ];
        }
    }

    return $result;
}

function getItemID($ID)
{
    $applications = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1058)->getItems([
        'filter' => [
            'ID' => $ID
        ]
    ]);
    foreach ($applications as $application) {
        $arApplication[] = [
            'ID' => $application->getData()['ID'],
            'TITLE' => $application->getData()['TITLE'],
            'DATE' => date('d.m.Y', strtotime($application->getData()['BEGINDATE'])),
            'ROUTE' => $application->getData()['UF_APP_PATH'],
            'SUM' => number_format($application->getData()['OPPORTUNITY'], 0, '', ' ') . ' руб.',
        ];
    }

    return $arApplication;
}

function startDocumentsBP($ID)
{
    $arErrorsTmp = array();
    $documentId = array("crm", "Bitrix\Crm\Integration\BizProc\Document\Dynamic", "DYNAMIC_1058_{$ID}");

    $wfId = CBPDocument::StartWorkflow(
        69,
        $documentId,
        array(),
        $arErrorsTmp
    );
}

function getDocument($ID)
{
    $documents = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1090)->getItems([
        'filter' => [
            'PARENT_ID_1058' => $ID,
        ]
    ]);
    if (!$documents) {
        startDocumentsBP($ID);
        $documents = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1090)->getItems([
            'filter' => [
                'PARENT_ID_1058' => $ID,
            ]
        ]);
    }

    $result = [];

    foreach ($documents as $document) {
        $data = $document->getData();
        $result[] = [
            'CUSTOMER_ACC_ID' => $data['UF_DOCS_CLIENT_CHECK'][0],
            'CARRIER_ACC_ID' => $data['UF_DOCS_CARRIER_CHECK'][0],
        ];
    }
    return $result;
}

function updateCustomerElement($ID, $sum, $date, $type)
{
    global $USER;
    $account = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1098)->getItem($ID);
    $accountData = $account->getData();
    $rsUser = CUser::GetByID($USER->GetID());
    $arUser = $rsUser->Fetch();

    $fullPayment = $accountData['OPPORTUNITY'];
    $prePayment = 0;
    if ($accountData['UF_CHECK_PREPAY_RECIEVED'] != '')
        $prePayment = explode('|', $accountData['UF_CHECK_PREPAY_RECIEVED'])[0];
    $partPayment = 0;
    if ($accountData['UF_CHECK_PAY_PART'] != '')
        $prePayment = explode('|', $accountData['UF_CHECK_PAY_PART'])[0];
    $balance = $fullPayment - $prePayment - $partPayment;

    $comment = 'Разнесена оплата из банка пользователем ' . $arUser['LAST_NAME'] . ' ' . $arUser['NAME'] . ' на сумму <b>' . number_format($sum, 0, '', ' ') . ' руб.</b> ';

    if($sum <= $balance){
        if($type == 'full'){
            $comment .= 'Дата оплаты установлена на <b>' . $date . '</b><br>';
            $account->set('UF_CHECK_PP_SUM', $sum);
            $account->set('UF_CHECK_PAY_DATE', $date);
            $account->set('UF_CHECK_PAY_COMMENT', $comment);
            $account->set('STAGE_ID', 'DT1098_21:SUCCESS');
            $account->save();
        }

        if($type == 'part'){
            $comment .= 'Дата частичной оплаты установлена на <b>' . $date . '</b><br>';
            $account->set('UF_CHECK_PAY_PART', $sum);
            $account->set('UF_CHECK_PAY_PART_DATE', $date);
            $account->set('UF_CHECK_PAY_COMMENT', $comment);
            $account->set('STAGE_ID', 'DT1098_21:UC_EVYSM0');
            $account->save();
        }

        if($type == 'pre'){
            $comment .= 'Дата предоплаты оплаты установлена на <b>' . $date . '</b><br>';
            $account->set('UF_CHECK_PREPAY_RECIEVED', $sum);
            $account->set('UF_CHECK_PP_DATE', $date);
            $account->set('UF_CHECK_PAY_COMMENT', $comment);
            $account->set('STAGE_ID', 'DT1098_21:UC_9A5S9V');
            $account->save();
        }
    }else{
        $comment = 'Ошибка! По заявке ' . $accountData['PARENT_ID_1058'] . ' внесено <b>' . number_format($sum, 0, '', ' ') . ' руб.</b>, что является больше остатка <b>' . number_format($balance, 0, '', ' ') . ' руб.</b><br>';
    }

    return $comment;
}

function updateCarrierElement($ID, $sum, $date, $type)
{
    global $USER;
    $account = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1136)->getItem($ID);
    $accountData = $account->getData();
    $rsUser = CUser::GetByID($USER->GetID());
    $arUser = $rsUser->Fetch();

    $fullPayment = $accountData['OPPORTUNITY'];
    $prePayment = 0;
    if ($accountData['UF_CARRIERCHECK_PREPAY_RECIEVED'] != '')
        $prePayment = explode('|', $accountData['UF_CARRIERCHECK_PREPAY_RECIEVED'])[0];
    $partPayment = 0;
    if ($accountData['UF_CARRIERCHECK_PAY_PART'] != '')
        $prePayment = explode('|', $accountData['UF_CARRIERCHECK_PAY_PART'])[0];
    $balance = $fullPayment - $prePayment - $partPayment;

    $comment = 'Разнесена оплата из банка пользователем ' . $arUser['LAST_NAME'] . ' ' . $arUser['NAME'] . ' на сумму ' . number_format($sum, 0, '', ' ') . ' руб. ';

    if($sum <= $balance){
        if($type == 'full'){
            $comment .= 'Дата оплаты установлена на <b>' . $date . '</b><br>';
            $account->set('UF_CARRIERCHECK_PP_SUM', $sum);
            $account->set('UF_CARRIERCHECK_PP_DATE', $date);
            $account->set('UF_CARRIERCHECK_PAY_COMMENT', $comment);
            $account->set('STAGE_ID', 'DT1136_35:SUCCESS');
            $account->save();
        }

        if($type == 'part'){
            $comment .= 'Дата частичной оплаты установлена на <b>' . $date . '</b><br>';
            $account->set('UF_CARRIERCHECK_PAY_PART', $sum);
            $account->set('UF_CARRIERCHECK_PAY_PART_DATEREAL', $date);
            $account->set('UF_CARRIERCHECK_PAY_COMMENT', $comment);
            $account->set('STAGE_ID', 'DT1136_35:UC_FH87OS');
            $account->save();
        }

        if($type == 'pre'){
            $comment .= 'Дата предоплаты оплаты установлена на <b>' . $date . '</b><br>';
            $account->set('UF_CARRIERCHECK_PREPAY_RECIEVED', $sum);
            $account->set('UF_CARRIERCHECK_PAY_PART_DATE', $date);
            $account->set('UF_CARRIERCHECK_PAY_COMMENT', $comment);
            $account->set('STAGE_ID', 'DT1136_35:UC_G602C9');
            $account->save();
        }
    }else{
        $comment = 'Ошибка! По заявке ' . $accountData['PARENT_ID_1058'] . ' внесено <b>' . number_format($sum, 0, '', ' ') . ' руб.</b>, что является больше остатка <b>' . number_format($balance, 0, '', ' ') . ' руб.</b><br>';
    }

    return $comment;
}

function actList()
{
    $result = [];
    $customers = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1098)->getItems([
        'filter' => ['!UF_CHECK_ACT_NUMBER' => '']
    ]);
    foreach ($customers as $customer) {
        $data = $customer->getData();
        if ($data['PARENT_ID_1090'] != '')
            $result[] = [
                'id' => $data['PARENT_ID_1090'],
                'title' => 'Акт #' . $data['UF_CHECK_ACT_NUMBER'],
                'entityId' => 'my_act',
                'tabs' => 'act-tabs'
            ];
    }

    $carriers = \Bitrix\Crm\Service\Container::getInstance()->getFactory(1136)->getItems([
        'filter' => ['!UF_CARRIERCHECK_UPD_NUMBER' => '']
    ]);
    foreach ($carriers as $carrier) {
        $data = $carrier->getData();
        if ($data['PARENT_ID_1090'] != '')
            $result[] = [
                'id' => $data['PARENT_ID_1090'],
                'title' => 'Акт #' . $data['UF_CARRIERCHECK_UPD_NUMBER'],
                'entityId' => 'my_act',
                'tabs' => 'act-tabs'
            ];
    }

    return json_encode($result);
}