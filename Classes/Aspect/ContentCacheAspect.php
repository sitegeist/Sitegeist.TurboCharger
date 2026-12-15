<?php

namespace Sitegeist\TurboCharger\Aspect;

use Neos\Flow\Annotations as Flow;
use Neos\Flow\Aop\JoinPointInterface;
use Sitegeist\TurboCharger\Service\SchedulingService;

#[Flow\Aspect]
#[Flow\Scope("singleton")]
class ContentCacheAspect
{
    #[Flow\Inject]
    protected SchedulingService $schedulingService;

    /**
     * This aspect is for Neos 8.x compatibility and can be removed, when Neos 8.x isn't supported anymore.
     *
     * See: \Flowpack\FullPageCache\Aspects\ContentCacheAspect->interceptLegacyNodeCacheFlush
     * See: \Flowpack\FullPageCache\Aspects\ContentCacheAspect->interceptNodeCacheFlush() for Neos 9.x cache flushing
     */
    #[Flow\After("method(Neos\Neos\Fusion\Cache\ContentCacheFlusher->commit())")]
    public function interceptLegacyNodeCacheFlush(JoinPointInterface $joinPoint): void
    {
       $this->schedulingService->scheduleModifiedUriForRefresh();
    }

}
