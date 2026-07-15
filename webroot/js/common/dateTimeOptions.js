var dateTimeOptions={
    currentText: t('datetime.now', {}, 'admin'),
    closeText: t('datetime.close', {}, 'admin'),
    nextText: "",
    prevText: "",
    showOtherMonths: true,
    selectOtherMonths: true,
    dateFormat: "dd/mm/yy",
    showTimepicker: true,
    showMinute:  true,
    showSecond: false,
    minute:0,
    stepMinute: 15,
    timeFormat:'HH:mm',
    controlType:'select',
    closeText: t('datetime.close', {}, 'admin'),
    prevText: t('datetime.previous', {}, 'admin'),
    nextText: t('datetime.next', {}, 'admin'),
    currentText: t('datetime.today', {}, 'admin'),
    monthNames: t('datetime.months', {}, 'admin'),
    monthNamesShort: t('datetime.months_short', {}, 'admin'),
    dayNames: t('datetime.days', {}, 'admin'),
    dayNamesShort: t('datetime.days_short', {}, 'admin'),
    dayNamesMin: t('datetime.days_min', {}, 'admin'),
    weekHeader: t('datetime.week', {}, 'admin'),
    beforeShow: function (input, inst) {
        var offset = $(input).offset();
        var height = $(input).height();
        window.setTimeout(function () {
             inst.dpDiv.css({ top: (offset.top + height + 14) + 'px', left: offset.left + 'px' })
        }, 1);
    }

}
