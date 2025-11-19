(function($) {
    $(document).ready(function() {
        var $spinButton = $('#spin-button');
        var $productCard = $('#product-card');
        var $emailFormContainer = $('#email-form-container');
        var $emailForm = $('#email-form');
        var $formMessage = $('#form-message');

        $spinButton.on('click', function() {
            var $button = $(this);
            $button.prop('disabled', true).text('Загрузка...');
            $formMessage.hide().text('');

            $.ajax({
                url: '?plugin=giftforyou&module=frontend&action=getRandomProduct',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'ok' && response.data) {
                        var product = response.data;
                        
                        // Заполняем карточку товара
                        $('#product-name').text(product.name);
                        $('#product-price').text('Цена: ' + product.price);
                        $('#product-link').attr('href', product.url);
                        $('#product-id').val(product.product_id || product.id);
                        
                        if (product.image_url) {
                            $('#product-image').attr('src', product.image_url).attr('alt', product.name);
                        }
                        
                        // Показываем карточку и форму
                        $productCard.slideDown();
                        $emailFormContainer.slideDown();
                        $button.hide();
                    } else {
                        $formMessage.text(response.errors || 'Произошла ошибка. Попробуйте позже.').show();
                        $button.prop('disabled', false).text('Крутить');
                    }
                },
                error: function() {
                    $formMessage.text('Произошла ошибка при загрузке. Попробуйте позже.').show();
                    $button.prop('disabled', false).text('Крутить');
                }
            });
        });

        $emailForm.on('submit', function(e) {
            e.preventDefault();
            
            var $submitButton = $(this).find('button[type="submit"]');
            $submitButton.prop('disabled', true).text('Отправка...');
            $formMessage.hide().text('');

            $.ajax({
                url: '?plugin=giftforyou&module=frontend&action=sendEmail',
                type: 'POST',
                data: {
                    email: $('#email').val(),
                    product_id: $('#product-id').val()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'ok' && response.data && response.data.success) {
                        $formMessage.text(response.data.message || 'Письмо успешно отправлено!').addClass('success').show();
                        $emailForm[0].reset();
                    } else {
                        $formMessage.text(response.errors || 'Произошла ошибка при отправке.').removeClass('success').show();
                        $submitButton.prop('disabled', false).text('Получить подарок');
                    }
                },
                error: function() {
                    $formMessage.text('Произошла ошибка при отправке. Попробуйте позже.').removeClass('success').show();
                    $submitButton.prop('disabled', false).text('Получить подарок');
                }
            });
        });
    });
})(jQuery);

