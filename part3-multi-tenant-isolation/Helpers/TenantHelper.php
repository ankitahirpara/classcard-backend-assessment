<?php
if (!function_exists('tenantId')) {
    function tenantId()
    {
        return app()->has('tenantId') ? app('tenantId') : null;
    }
}
