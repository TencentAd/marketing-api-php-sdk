<?php
namespace TencentAds\Container\V3;

use GuzzleHttp\Client;
use TencentAds\Api\V3\WechatChannelsAdAccountCancelLogoutQrcodeApi;
use TencentAds\Kernel\V3\ApiContainer;
use TencentAds\Kernel\V3\HeaderHandler;
use TencentAds\Middleware\Model\MiddlewareRequest;
use TencentAds\V3\TencentAds;

class WechatChannelsAdAccountCancelLogoutQrcodeApiContainer extends ApiContainer
{
    /** @var WechatChannelsAdAccountCancelLogoutQrcodeApi */
    public $apiInstance;


    /**
     * @param TencentAds $app
     * @param Client $client
     * @return WechatChannelsAdAccountCancelLogoutQrcodeApiContainer
     */
    public function init(TencentAds $app, Client $client)
    {
        parent::init($app, $client);
        $this->apiInstance = new WechatChannelsAdAccountCancelLogoutQrcodeApi($client, $app->getConfig(), new HeaderHandler());
        return $this;
    }


    /**
     * Handle WechatChannelsAdAccountCancelLogoutQrcodeApi wechatChannelsAdAccountCancelLogoutQrcodeGet function
     * @param array params
     * @return mixed
     * @throws \TencentAds\ApiException
     * @throws \TencentAds\Exception\TencentAdsResponseException
     */
    public function get(array $params = [])
    {
        return $this->handleMiddleware('get', $params, function(MiddlewareRequest $request) {
            $params = $request->getApiMethodArguments();
            $accountId = isset($params['account_id']) ? $params['account_id'] : null;
            $wechatChannelsAdAccountId = isset($params['wechat_channels_ad_account_id']) ? $params['wechat_channels_ad_account_id'] : null;
            $fields = isset($params['fields']) ? $params['fields'] : null;
            $response = $this->apiInstance->wechatChannelsAdAccountCancelLogoutQrcodeGet($accountId, $wechatChannelsAdAccountId, $fields);
            return $this->handleResponse($response);
        });
    }


    /**
     * Handle WechatChannelsAdAccountCancelLogoutQrcodeApi wechatChannelsAdAccountCancelLogoutQrcodeGetAsync function
     * @param array params
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function getAsync(array $params = [])
    {
        return $this->handleMiddleware('get', $params, function(MiddlewareRequest $request) {
            $params = $request->getApiMethodArguments();
            $accountId = isset($params['account_id']) ? $params['account_id'] : null;
            $wechatChannelsAdAccountId = isset($params['wechat_channels_ad_account_id']) ? $params['wechat_channels_ad_account_id'] : null;
            $fields = isset($params['fields']) ? $params['fields'] : null;
            $response = $this->apiInstance->wechatChannelsAdAccountCancelLogoutQrcodeGetAsync($accountId, $wechatChannelsAdAccountId, $fields);
            return $response;
        });
    }
}
