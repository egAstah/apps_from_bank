$(document).ready(function () {
    const actItems = $.parseJSON($('#act_items').text());
    
    $(document).on('change', '#file', function (){
        $('#add_file_form').trigger('submit')
    })

    $(".drop-application").map(function () {
        let dataID = $(this).attr('data-id')
        let inputID = dataID.split('_')[2]
        let canvas = new bootstrap.Offcanvas('#' + dataID)
        let arApplication = []
        let dialog = new BX.UI.EntitySelector.Dialog({
            targetNode: $('.drop-application[data-id="' + dataID + '"]'),
            enableSearch: true,
            context: 'CRM',
            multiple: true,
            entities: [
                {
                    id: 'dynamic_multiple',
                    dynamicLoad: true,
                    dynamicSearch: true,
                    options: {
                        'dynamicTypeIds': [1058]
                    }
                }
            ],
            events: {
                'Item:onSelect': function (event) {
                    let applicationID = event.getData().item.id.split(':')[1]
                    arApplication.push(applicationID)
                },
                'onShow': function (event) {
                    let dialog = event.getTarget();
                    let idPopup = dialog.popup.popupContainer.id
                    $('#' + idPopup).attr('data-id', dataID)
                },
                'Item:onDeselect': function (event) {
                    let deselectedItem = event.getData().item.id.split(':')[1]
                    for (let i = 0; i <= arApplication.length - 1; i++) {
                        if (arApplication[i] === deselectedItem) {
                            arApplication.splice(i, 1);
                        }
                    }
                },
                'onHide': function (event) {
                    if (arApplication.length > 0) {
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arApplication: arApplication,
                                inputID: inputID,
                                event: 'application'
                            },
                            success: function (data) {
                                $('.result_table[data-id="' + inputID + '"]').html(data)
                                canvas.show()
                            }
                        });
                    }
                }
            }
        });
        $(document).on('click', '.drop-application[data-id="' + dataID + '"]', function (e) {
            dialog.show()
        })
        $(document).on('click', '.start_btn[data-id="' + inputID + '"]', function (e) {
            let btnDataID = $(this).attr('data-id')
            let postupilo = Number($('.sum_received[data-id="' + btnDataID + '"]').val())
            let spisano = Number($('.sum_wof[data-id="' + btnDataID + '"]').val())
            let date = $('.date_acc[data-id="' + btnDataID + '"]').val()
            let typePayment = $('.type_payment[data-id="' + btnDataID + '"]').val()
            let val = 0;
            let arAppID = [];
            let arSumApp = [];
            $('.input_sum[data-id="' + btnDataID + '"]').map(function () {
                arAppID.push($(this).attr('data-application'))
                arSumApp.push($(this).val())
                val += Number($(this).val())
            }).get();

            if (postupilo > 0) {
                if (val === postupilo) {
                    if(typePayment != 'не выбрано'){
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAppID: arAppID,
                                inputID: inputID,
                                arSumApp: arSumApp,
                                date: date,
                                typePayment: typePayment,
                                event: 'app_customer'
                            },
                            success: function (data) {
                                $('.result_comment[data-id="' + inputID + '"]').html(data)
                            }
                        });
                    }else{
                        alert('Не выбран тип оплаты')
                    }
                } else {
                    alert('Сумма по заявкам (' + val + ') должна быть равна сумме поступления (' + postupilo + ')')
                }
            }

            if (spisano > 0) {
                if (val === spisano) {
                    if(typePayment != 'не выбрано'){
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAppID: arAppID,
                                inputID: inputID,
                                arSumApp: arSumApp,
                                date: date,
                                typePayment: typePayment,
                                event: 'app_customer'
                            },
                            success: function (data) {
                                $('.result_comment[data-id="' + inputID + '"]').html(data)
                            }
                        });
                    }else{
                        alert('Не выбран тип оплаты')
                    }
                } else {
                    alert('Сумма по заявкам (' + val + ') должна быть равна сумме списания (' + spisano + ')')
                }
            }
        })
    }).get();

    $(".drop-account").map(function () {
        let dataID = $(this).attr('data-id')
        let inputID = dataID.split('_')[2]
        let canvas = new bootstrap.Offcanvas('#' + dataID)
        let arAccount = []
        let dialog = new BX.UI.EntitySelector.Dialog({
            targetNode: $('.drop-account[data-id="' + dataID + '"]'),
            enableSearch: true,
            context: 'CRM',
            multiple: true,
            entities: [
                {
                    id: 'dynamic_multiple',
                    dynamicLoad: true,
                    dynamicSearch: true,
                    options: {
                        'dynamicTypeIds': [1098, 1136]
                    }
                }
            ],
            events: {
                'Item:onSelect': function (event) {
                    arAccount.push(event.getData().item.id)
                },
                'onShow': function (event) {
                    let dialog = event.getTarget();
                    let idPopup = dialog.popup.popupContainer.id
                    $('#' + idPopup).attr('data-id', dataID)
                },
                'Item:onDeselect': function (event) {
                    for (let i = 0; i <= arAccount.length - 1; i++) {
                        if (arAccount[i] === event.getData().item.id) {
                            arAccount.splice(i, 1);
                        }
                    }
                },
                'onHide': function (event) {
                    if (arAccount.length > 0) {
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAccount: arAccount,
                                inputID: inputID,
                                event: 'account'
                            },
                            success: function (data) {
                                $('.result_table[data-id="' + inputID + '"]').html(data)
                                canvas.show()
                            }
                        });
                    }
                }
            }
        });
        $(document).on('click', '.drop-account[data-id="' + dataID + '"]', function (e) {
            dialog.show()
        })
        $(document).on('click', '.start_btn[data-id="' + inputID + '"]', function (e) {
            let btnDataID = $(this).attr('data-id')
            let postupilo = Number($('.sum_received[data-id="' + btnDataID + '"]').val())
            let spisano = Number($('.sum_wof[data-id="' + btnDataID + '"]').val())
            let date = $('.date_acc[data-id="' + btnDataID + '"]').val()
            let typePayment = $('.type_payment[data-id="' + btnDataID + '"]').val()
            let val = 0;
            let arAppID = [];
            let arSumApp = [];
            $('.input_sum[data-id="' + btnDataID + '"]').map(function () {
                arAppID.push($(this).attr('data-application'))
                arSumApp.push($(this).val())
                val += Number($(this).val())
            }).get();

            if (postupilo > 0) {
                if (val === postupilo) {
                    if(typePayment != 'не выбрано'){
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAppID: arAppID,
                                inputID: inputID,
                                arSumApp: arSumApp,
                                date: date,
                                typePayment: typePayment,
                                event: 'app_customer'
                            },
                            success: function (data) {
                                $('.result_comment[data-id="' + inputID + '"]').html(data)
                            }
                        });
                    }else{
                        alert('Не выбран тип оплаты')
                    }
                } else {
                    alert('Сумма по заявкам (' + val + ') должна быть равна сумме поступления (' + postupilo + ')')
                }
            }

            if (spisano > 0) {
                if (val === spisano) {
                    if(typePayment != 'не выбрано'){
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAppID: arAppID,
                                inputID: inputID,
                                arSumApp: arSumApp,
                                date: date,
                                typePayment: typePayment,
                                event: 'app_customer'
                            },
                            success: function (data) {
                                $('.result_comment[data-id="' + inputID + '"]').html(data)
                            }
                        });
                    }else{
                        alert('Не выбран тип оплаты')
                    }
                } else {
                    alert('Сумма по заявкам (' + val + ') должна быть равна сумме списания (' + spisano + ')')
                }
            }
        })
    }).get();

    $(".drop-act").map(function () {
        let dataID = $(this).attr('data-id')
        let inputID = dataID.split('_')[2]
        let canvas = new bootstrap.Offcanvas('#' + dataID)
        let arAccount = []
        let dialog = new BX.UI.EntitySelector.Dialog({
            targetNode: $('.drop-act[data-id="' + dataID + '"]'),
            enableSearch: true,
            context: 'CRM',
            multiple: true,
            tabs: [
                {id: 'act-tabs', title: 'Номера актов'},
            ],
            items:actItems,
            events: {
                'Item:onSelect': function (event) {
                    arAccount.push(event.getData().item.id)
                },
                'onShow': function (event) {
                    let dialog = event.getTarget();
                    let idPopup = dialog.popup.popupContainer.id
                    $('#' + idPopup).attr('data-id', dataID)
                },
                'Item:onDeselect': function (event) {
                    for (let i = 0; i <= arAccount.length - 1; i++) {
                        if (arAccount[i] === event.getData().item.id) {
                            arAccount.splice(i, 1);
                        }
                    }
                },
                'onHide': function (event) {
                    if (arAccount.length > 0) {
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAccount: arAccount,
                                inputID: inputID,
                                event: 'act'
                            },
                            success: function (data) {
                                $('.result_table[data-id="' + inputID + '"]').html(data)
                                canvas.show()
                            }
                        });
                    }
                }
            }
        });
        $(document).on('click', '.drop-act[data-id="' + dataID + '"]', function (e) {
            dialog.show()
        })
        $(document).on('click', '.start_btn[data-id="' + inputID + '"]', function (e) {
            let btnDataID = $(this).attr('data-id')
            let postupilo = Number($('.sum_received[data-id="' + btnDataID + '"]').val())
            let spisano = Number($('.sum_wof[data-id="' + btnDataID + '"]').val())
            let date = $('.date_acc[data-id="' + btnDataID + '"]').val()
            let typePayment = $('.type_payment[data-id="' + btnDataID + '"]').val()
            let val = 0;
            let arAppID = [];
            let arSumApp = [];
            $('.input_sum[data-id="' + btnDataID + '"]').map(function () {
                arAppID.push($(this).attr('data-application'))
                arSumApp.push($(this).val())
                val += Number($(this).val())
            }).get();

            if (postupilo > 0) {
                if (val === postupilo) {
                    if(typePayment != 'не выбрано'){
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAppID: arAppID,
                                inputID: inputID,
                                arSumApp: arSumApp,
                                date: date,
                                typePayment: typePayment,
                                event: 'app_customer'
                            },
                            success: function (data) {
                                $('.result_comment[data-id="' + inputID + '"]').html(data)
                            }
                        });
                    }else{
                        alert('Не выбран тип оплаты')
                    }
                } else {
                    alert('Сумма по заявкам (' + val + ') должна быть равна сумме поступления (' + postupilo + ')')
                }
            }

            if (spisano > 0) {
                if (val === spisano) {
                    if(typePayment != 'не выбрано'){
                        $.ajax({
                            url: './ajax.php',
                            method: 'post',
                            dataType: 'html',
                            data: {
                                arAppID: arAppID,
                                inputID: inputID,
                                arSumApp: arSumApp,
                                date: date,
                                typePayment: typePayment,
                                event: 'app_customer'
                            },
                            success: function (data) {
                                $('.result_comment[data-id="' + inputID + '"]').html(data)
                            }
                        });
                    }else{
                        alert('Не выбран тип оплаты')
                    }
                } else {
                    alert('Сумма по заявкам (' + val + ') должна быть равна сумме списания (' + spisano + ')')
                }
            }
        })
    }).get();
})