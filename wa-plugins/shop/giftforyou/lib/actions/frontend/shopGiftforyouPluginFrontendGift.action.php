<?php

class shopGiftforyouPluginFrontendGiftAction extends waViewAction
{
    public function execute()
    {
        $this->setLayout(new shopFrontendLayout());
        $this->getResponse()->setTitle('Подарок для вас!');
        
        // Подключаем статические файлы плагина
        $this->view->assign('plugin_url', wa()->getAppStaticUrl('shop') . 'plugins/giftforyou/');
    }
}

