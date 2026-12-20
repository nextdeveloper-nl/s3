<?php

namespace NextDeveloper\S3\Http\Transformers;

use Illuminate\Support\Facades\Cache;
use NextDeveloper\Commons\Common\Cache\CacheHelper;
use NextDeveloper\S3\Database\Models\Servers;
use NextDeveloper\S3\Http\Transformers\AbstractTransformers\AbstractServersTransformer;

/**
 * Class ServersTransformer. This class is being used to manipulate the data we are serving to the customer
 *
 * @package NextDeveloper\S3\Http\Transformers
 */
class ServersTransformer extends AbstractServersTransformer
{

    /**
     * Secrets that must never leave the API. Stripped on every return path,
     * including cache hits, because entries cached before this fix still
     * contain the plaintext values.
     */
    private const HIDDEN_FIELDS = ['agent_api_key'];

    private function stripSecrets(array $transformed): array
    {
        foreach (self::HIDDEN_FIELDS as $field) {
            unset($transformed[$field]);
        }

        return $transformed;
    }

    /**
     * @param Servers $model
     *
     * @return array
     */
    public function transform(Servers $model)
    {
        $transformed = Cache::get(
            CacheHelper::getKey('Servers', $model->uuid, 'Transformed')
        );

        if(!$transformed) {
            $transformed = $this->stripSecrets(parent::transform($model));

            Cache::set(
                CacheHelper::getKey('Servers', $model->uuid, 'Transformed'),
                $transformed
            );
        }

        return $this->stripSecrets($transformed);
    }
}
