<x-tests.app>
    <x-slot name="header">ヘッダー1</x-slot>
コンポネントテスト１

    <x-tests.card title="タイトル１" content="本文１" :message="$message" />
    <x-tests.card title="タイトル2" />
    <x-tests.card title="CSS changed" class="bg-red-300" />
</x-tests.app>
