<?php

arch('does not use debug functions')
    ->expect(['dd', 'ds', 'dump', 'dsd', 'dsq'])
    ->not->toBeUsed();
