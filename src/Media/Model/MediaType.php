<?php

namespace App\Media\Model;

enum MediaType: string
{
    case Image = 'image';
    case Video = 'video';
}