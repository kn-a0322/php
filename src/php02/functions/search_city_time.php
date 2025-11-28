<?php
function searchCityTime($city_name)
//function:特定の処理をひとまとまりにして再利用可能にする 。関数名：searchCityTime、$city_nameは引数　//
{
require('config/cities.php');

  foreach ($cities as $city) {
    if ($city['name'] === $city_name) {
      $date_time = new DateTime('', new DateTimeZone($city['time_zone']));
      $time = $date_time->format('H:i');
      $city['time'] = $time;

      return $city;
    }
  }
}
          //＄city["time_zone"]→タイムゾーン情報を作り出している部分（Australia/Sydoneyなど）
          //new DateTimeZone →DateTimeZoneという設計図（クラス）を使って、シドニーのタイムゾーン情報だけが入った専用のオブジェクト（箱）を新しく作る
          //new DateTime →「現在の時刻」を記録し、シドニーのタイムゾーンの箱を渡すことで、「この時計はシドニーの現在時間を表しなさい」と指示。この指示に$date_timeという名前のラベルを貼り、いつでも使えるようにする
          //newによって、「タイムゾーンという設計図」から「タイムゾーンオブジェクト」を。「日時という設計図」から「日時オブジェクト」をそれぞれ独立した実体として生成し、正確な時刻の計算を可能にしている

