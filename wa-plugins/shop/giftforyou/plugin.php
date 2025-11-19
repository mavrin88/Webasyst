<?php
/**
 * Plugin Name: Подарок для вас
 * Plugin ID: giftforyou
 * Description: Плагин для акции "Подарок для вас" - случайный товар из списка
 * Version: 1.0.0
 */

class shopGiftforyouPlugin extends shopPlugin
{
    /**
     * Получить настройки плагина
     */
    public function getSettings()
    {
        $settings = parent::getSettings();
        if (!isset($settings['product_list_id'])) {
            $settings['product_list_id'] = '';
        }
        return $settings;
    }

    /**
     * Сохранить настройки плагина
     */
    public function saveSettings($settings = array())
    {
        return parent::saveSettings($settings);
    }

    /**
     * Обработка роутинга для публичной страницы
     */
    public function routing($route = array())
    {
        $routes = array();
        $routes[] = array(
            'url' => 'gift',
            'app' => 'shop',
            'module' => 'frontend',
            'action' => 'gift',
            'plugin' => 'giftforyou',
        );
        return $routes;
    }

    /**
     * Получить случайный товар из списка
     */
    public function getRandomProduct()
    {
        $settings = $this->getSettings();
        $list_id = isset($settings['product_list_id']) ? intval($settings['product_list_id']) : 0;

        if (empty($list_id)) {
            return null;
        }

        // Получаем товары из списка (set)
        $set_products_model = new shopSetProductsModel();
        $product_ids = $set_products_model->select('product_id')->where('set_id = i:set_id', array('set_id' => $list_id))->fetchAll('product_id');

        if (empty($product_ids)) {
            return null;
        }

        // Преобразуем в массив ID
        $ids = array_keys($product_ids);

        if (empty($ids)) {
            return null;
        }

        // Выбираем случайный ID
        $random_id = $ids[array_rand($ids)];

        // Получаем полную информацию о товаре
        $product_model = new shopProductModel();
        $product = $product_model->getById($random_id);

        if (!$product || !$product['status']) {
            return null;
        }

        // Получаем изображение товара
        $product_images_model = new shopProductImagesModel();
        $images = $product_images_model->getImages($random_id);
        $product['image'] = !empty($images) ? reset($images) : null;

        // Получаем цену товара
        $product['price'] = shop_currency($product['price'], $product['currency'], null, false);

        return $product;
    }

    /**
     * Отправить письмо пользователю
     */
    public function sendGiftEmail($email, $product)
    {
        if (empty($email) || empty($product)) {
            return false;
        }

        $view = wa()->getView();
        $view->assign('product', $product);
        
        // Формируем URL товара
        $product_url = '';
        if (!empty($product['url'])) {
            $product_url = wa()->getRouteUrl('shop/frontend/product', array('product_url' => $product['url']), true);
        } else {
            $product_url = wa()->getRouteUrl('shop/frontend/product', array('id' => $product['id']), true);
        }
        $view->assign('product_url', $product_url);

        $subject = 'Ваш подарок!';
        $template_path = wa()->getAppPath('plugins/giftforyou/templates/mail/gift_email.html', 'shop');
        $body = $view->fetch($template_path);

        $mailer = new waMailMessage($subject, $body);
        $mailer->setTo($email);
        $mailer->setFrom(wa()->getSetting('email', '', 'shop'));

        return $mailer->send();
    }
}

