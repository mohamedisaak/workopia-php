<!-- This will have helper functions that we can use all around the site -->
<?php
/**
 * Get the base path. The function will help with path when including files
 * @param string $path
 * @return string
 */
function basePath($path = '')
{
  return __DIR__ . '/' . $path;
}
