<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php'); ?>
<? include "./function.php"; ?>
<?php
if ($_FILES) {
    if(arrayFile($_FILES['file']['tmp_name']))
        $file = arrayFile($_FILES['file']['tmp_name']);
    else $file = arrayFile2($_FILES['file']['tmp_name']);
}
$APPLICATION->SetTitle('Загрузка из клиент-банка');
?>
<!doctype html>
<html lang="ru">
<head>
    <title>Загрузка из клиент-банка</title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="./css/main.css" rel="stylesheet"/>
</head>
<body>
<div class="d-none" id="act_items"><?=actList()?></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <form method="post" enctype="multipart/form-data" class="mb-3 mt-3" id="add_file_form">
                <div class="input-group">
                    <input type="file" class="form-control" name="file" id="file" required>
                </div>
            </form>
            <? if ($file): ?>
                <div class="table_overflow mt-3">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Номер</th>
                            <th>Поступило</th>
                            <th>Списано</th>
                            <th>Получатель</th>
                            <th>Плательщик</th>
                            <th>Назначение платежа</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        <? foreach ($file as $item): ?>
                            <tr>
                                <td class="select_rows" style="cursor: pointer"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#detail_rows_<?= $item['NUMBER'] ?>"
                                    aria-controls="offcanvasBottom"
                                    data-id="<?= $item['NUMBER'] ?>"
                                ><?= $item['DATE'] ?></td>
                                <td class="select_rows" style="cursor: pointer"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#detail_rows_<?= $item['NUMBER'] ?>"
                                    aria-controls="offcanvasBottom"
                                    data-id="<?= $item['NUMBER'] ?>"
                                ><?= $item['NUMBER'] ?></td>
                                <td class="select_rows" style="cursor: pointer; width: 150px;"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#detail_rows_<?= $item['NUMBER'] ?>"
                                    aria-controls="offcanvasBottom"
                                    data-id="<?= $item['NUMBER'] ?>"
                                ><?= $item['RECEIVED'] ?></td>
                                <td class="select_rows" style="cursor: pointer; width: 150px;"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#detail_rows_<?= $item['NUMBER'] ?>"
                                    aria-controls="offcanvasBottom"
                                    data-id="<?= $item['NUMBER'] ?>"
                                ><?= $item['W_OFF'] ?></td>
                                <td class="select_rows" style="cursor: pointer; width: 200px;"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#detail_rows_<?= $item['NUMBER'] ?>"
                                    aria-controls="offcanvasBottom"
                                    data-id="<?= $item['NUMBER'] ?>"
                                ><?= $item['COMPANY'] ?></td>
                                <td class="select_rows" style="cursor: pointer; width: 200px;"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#detail_rows_<?= $item['NUMBER'] ?>"
                                    aria-controls="offcanvasBottom"
                                    data-id="<?= $item['NUMBER'] ?>"
                                ><?= $item['COMPANY_1'] ?></td>
                                <td class="select_rows" style="cursor: pointer"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#detail_rows_<?= $item['NUMBER'] ?>"
                                    aria-controls="offcanvasBottom"
                                    data-id="<?= $item['NUMBER'] ?>"
                                ><?= $item['PURPOSE'] ?></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="ui-btn ui-btn-primary" type="button" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                            Прикрепить
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item drop-account"
                                                   href="#"
                                                   data-id="detail_rows_<?= $item['NUMBER'] ?>"
                                                   data-received="<?= $item['RECEIVED'] ?>"
                                                   data-w-off="<?= $item['W_OFF'] ?>"
                                                   data-date="<?= $item['DATE'] ?>"
                                                >
                                                    По номеру счета
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item drop-application"
                                                   href="#"
                                                   data-id="detail_rows_<?= $item['NUMBER'] ?>"
                                                   data-received="<?= $item['RECEIVED'] ?>"
                                                   data-w-off="<?= $item['W_OFF'] ?>"
                                                   data-date="<?= $item['DATE'] ?>"
                                                   id="btn_application"
                                                >
                                                    По номеру заявки
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item drop-act"
                                                   href="#"
                                                   data-id="detail_rows_<?= $item['NUMBER'] ?>"
                                                   data-received="<?= $item['RECEIVED'] ?>"
                                                   data-w-off="<?= $item['W_OFF'] ?>"
                                                   data-date="<?= $item['DATE'] ?>"
                                                   id="btn_act"
                                                >
                                                    По номеру акта
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <? endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <? endif; ?>
        </div>
    </div>
</div>
<? if ($file): ?>
    <? foreach ($file as $item): ?>
        <div class="offcanvas offcanvas-bottom" data-bs-scroll="true" tabindex="-1"
             id="detail_rows_<?= $item['NUMBER'] ?>">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Прикрепленные заявки по оплате №<?= $item['NUMBER'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Закрыть"></button>
            </div>
            <div class="offcanvas-body">
                <?
                $sumReceived = $sumWOF = 0;
                if ($item['RECEIVED'] == '0.00 руб.') $sumReceived = 0;
                else $sumReceived = explode('руб', str_replace(' ', '', $item['RECEIVED']))[0];
                if ($item['W_OFF'] == '0.00 руб.') $sumWOF = 0;
                else $sumWOF = explode('руб', str_replace(' ', '', $item['W_OFF']))[0];
                ?>
                <div class="d-flex mb-3">
                    <div class="me-2">
                        <label>Поступило</label>
                        <input type="text" class="sum_received form-control" value="<?= $sumReceived ?>" data-id="<?= $item['NUMBER'] ?>" readonly>
                    </div>
                    <div>
                        <label>Списано</label>
                        <input type="text" class="sum_wof form-control" value="<?= $sumWOF ?>" data-id="<?= $item['NUMBER'] ?>" readonly>
                    </div>
                </div>
                <input type="hidden" class="date_acc" value="<?= $item['DATE'] ?>" data-id="<?= $item['NUMBER'] ?>">
                <div class="result_table" data-id="<?= $item['NUMBER'] ?>"></div>
                <div class="result_comment" data-id="<?= $item['NUMBER'] ?>"></div>
                <div class="d-flex justify-content-end">
                    <button class="ui-btn ui-btn-success start_btn" data-id="<?= $item['NUMBER'] ?>" id="start">Разнести выписку</button>
                </div>
            </div>
        </div>
    <? endforeach; ?>
<? endif; ?>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
<script src="./js/jquery.js"></script>
<script src="./js/main.js"></script>
</body>
</html>
<? require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php'); ?>
