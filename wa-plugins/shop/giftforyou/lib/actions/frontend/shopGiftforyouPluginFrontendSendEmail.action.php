<?php

class shopGiftforyouPluginFrontendSendEmailAction extends waJsonController
{
    public function execute()
    {
        $email = waRequest::post('email', '', 'string');
        $product_id = waRequest::post('product_id', 0, 'int');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors = 'Укажите корректный email адрес.';
            return;
        }

        if (empty($product_id)) {
            $this->errors = 'Не указан товар.';
            return;
        }

        // Получаем информацию о товаре
        $product_model = new shopProductModel();
        $product = $product_model->getById($product_id);

        if (!$product) {
            $this->errors = 'Товар не найден.';
            return;
        }

        // Получаем изображение товара (не обязательно для email, но оставляем для совместимости)
        $product_images_model = new shopProductImagesModel();
        $images = $product_images_model->getImages($product_id);
        $product['image'] = !empty($images) ? reset($images) : null;

        // Получаем цену товара
        $product['price'] = shop_currency($product['price'], $product['currency'], null, false);

        // Отправляем письмо
        $plugin = wa()->getPlugin('giftforyou');
        $result = $plugin->sendGiftEmail($email, $product);

        if (!$result) {
            $this->errors = 'Не удалось отправить письмо. Попробуйте позже.';
            return;
        }

        $this->response = array(
            'success' => true,
            'message' => 'Письмо успешно отправлено!',
        );
    }
}

