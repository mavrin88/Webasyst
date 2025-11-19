<?php

class shopGiftforyouPluginBackendSettingsAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa()->getPlugin('giftforyou');
        $this->view->assign('settings', $plugin->getSettings());
    }
}

