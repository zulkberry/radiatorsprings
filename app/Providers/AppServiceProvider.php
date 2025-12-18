<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\View\Components\Accordion;
use App\View\Components\Alert;
use App\View\Components\Avatar;
use App\View\Components\Badge;
use App\View\Components\Button;
use App\View\Components\Calendar;
use App\View\Components\Card;
use App\View\Components\Carousel;
use App\View\Components\Chart;
use App\View\Components\Checkbox;
use App\View\Components\Choices;
use App\View\Components\ChoicesOffline;
use App\View\Components\Collapse;
use App\View\Components\Colorpicker;
use App\View\Components\DatePicker;
use App\View\Components\DateTime;
use App\View\Components\Diff;
use App\View\Components\Drawer;
use App\View\Components\Dropdown;
use App\View\Components\Editor;
use App\View\Components\Errors;
use App\View\Components\File;
use App\View\Components\Form;
use App\View\Components\Header;
use App\View\Components\Hr;
use App\View\Components\Icon;
use App\View\Components\ImageGallery;
use App\View\Components\ImageLibrary;
use App\View\Components\Input;
use App\View\Components\Kbd;
use App\View\Components\ListItem;
use App\View\Components\Loading;
use App\View\Components\Main;
use App\View\Components\MainPage;
use App\View\Components\Markdown;
use App\View\Components\Menu;
use App\View\Components\MenuItem;
use App\View\Components\MenuItemSpd;
use App\View\Components\MenuItemNav;
use App\View\Components\MenuItemSub;
use App\View\Components\MenuSeparator;
use App\View\Components\MenuSub;
use App\View\Components\MenuTitle;
use App\View\Components\Modal;
use App\View\Components\Nav;
use App\View\Components\Pagination;
use App\View\Components\Password;
use App\View\Components\Pin;
use App\View\Components\Popover;
use App\View\Components\Progress;
use App\View\Components\ProgressRadial;
use App\View\Components\Radio;
use App\View\Components\Range;
use App\View\Components\Rating;
use App\View\Components\Select;
use App\View\Components\SelectGroup;
use App\View\Components\Signature;
use App\View\Components\Spotlight;
use App\View\Components\Stat;
use App\View\Components\Step;
use App\View\Components\Steps;
use App\View\Components\Swap;
use App\View\Components\Tab;
use App\View\Components\Table;
use App\View\Components\Tabs;
use App\View\Components\Tags;
use App\View\Components\Textarea;
use App\View\Components\ThemeToggle;
use App\View\Components\TimelineItem;
use App\View\Components\Toast;
use App\View\Components\Toggle;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerComponents();
        $this->registerBladeDirectives();
    }

    public function registerComponents()
    {
        // Alias untuk menghindari bentrok dengan BladeUI Icons
        Blade::component('BladeUI\Icons\Components\Icon', 'svg');

        // Pendaftaran komponen tanpa prefix
        Blade::component('mary-button', Button::class);
        Blade::component('mary-card', Card::class);
        Blade::component('mary-icon', Icon::class);
        Blade::component('mary-input', Input::class);
        Blade::component('mary-list-item', ListItem::class);
        Blade::component('mary-modal', Modal::class);
        Blade::component('mary-menu', Menu::class);
        Blade::component('mary-menu-item', MenuItem::class);
        Blade::component('mary-menu-item-spd', MenuItemSpd::class);
        Blade::component('mary-menu-item', MenuItemNav::class);
        Blade::component('mary-menu-item-sub', MenuItemSub::class);
        Blade::component('mary-header', Header::class);
        Blade::component('mary-pagination', Pagination::class);

        $prefix = config('mary.prefix', 'mary-');

        // Pendaftaran komponen dengan prefix
        $components = [
            'accordion' => Accordion::class,
            'alert' => Alert::class,
            'avatar' => Avatar::class,
            'badge' => Badge::class,
            'button' => Button::class,
            'calendar' => Calendar::class,
            'card' => Card::class,
            'chart' => Chart::class,
            'checkbox' => Checkbox::class,
            'choices' => Choices::class,
            'choices-offline' => ChoicesOffline::class,
            'collapse' => Collapse::class,
            'colorpicker' => Colorpicker::class,
            'datepicker' => DatePicker::class,
            'datetime' => DateTime::class,
            'diff' => Diff::class,
            'drawer' => Drawer::class,
            'dropdown' => Dropdown::class,
            'editor' => Editor::class,
            'errors' => Errors::class,
            'file' => File::class,
            'form' => Form::class,
            'header' => Header::class,
            'hr' => Hr::class,
            'icon' => Icon::class,
            'image-gallery' => ImageGallery::class,
            'image-library' => ImageLibrary::class,
            'input' => Input::class,
            'kbd' => Kbd::class,
            'list-item' => ListItem::class,
            'loading' => Loading::class,
            'markdown' => Markdown::class,
            'menu' => Menu::class,
            'menu-item' => MenuItem::class,
            'menu-item-spd' => MenuItemSpd::class,
            'menu-item-nav' => MenuItemNav::class,
            'menu-item-sub' => MenuItemSub::class,
            'menu-separator' => MenuSeparator::class,
            'menu-sub' => MenuSub::class,
            'menu-title' => MenuTitle::class,
            'main' => Main::class,
            'main-page' => MainPage::class,
            'nav' => Nav::class,
            'pagination' => Pagination::class,
            'password' => Password::class,
            'pin' => Pin::class,
            'popover' => Popover::class,
            'progress' => Progress::class,
            'progress-radial' => ProgressRadial::class,
            'radio' => Radio::class,
            'range' => Range::class,
            'rating' => Rating::class,
            'select' => Select::class,
            'select-group' => SelectGroup::class,
            'signature' => Signature::class,
            'spotlight' => Spotlight::class,
            'stat' => Stat::class,
            'steps' => Steps::class,
            'step' => Step::class,
            'swap' => Swap::class,
            'table' => Table::class,
            'tab' => Tab::class,
            'tabs' => Tabs::class,
            'tags' => Tags::class,
            'textarea' => Textarea::class,
            'timeline-item' => TimelineItem::class,
            'theme-toggle' => ThemeToggle::class,
            'toast' => Toast::class,
            'toggle' => Toggle::class,
            'carousel' => Carousel::class,
        ];

        foreach ($components as $alias => $class) {
            Blade::component($prefix . $alias, $class);
        }
    }

    public function registerBladeDirectives(): void
    {
        Blade::directive('scope', function ($expression) {
            // Debugging: Pastikan Blade mengirim parameter dengan benar
            // dd($expression);

            // Split berdasarkan koma, kecuali jika berada dalam tanda kurung
            $directiveArguments = preg_split("/,(?![^\(\(]*[\)\)])/", $expression);
            $directiveArguments = array_map('trim', $directiveArguments);

            // Pastikan memiliki minimal 2 parameter (nama slot dan argumen fungsi)
            if (count($directiveArguments) < 2) {
                throw new \Exception("Blade directive @scope requires at least two arguments.");
            }

            [$name, $functionArguments] = $directiveArguments;

            // Bersihkan tanda kutip yang tidak perlu dari nama slot
            $name = trim($name, " '\"");

            // Pastikan nama slot menggunakan format yang sesuai untuk Blade
            $name = str_replace('.', '___', $name);

            // Variabel yang akan "dibawa" ke dalam scope
            $uses = array_diff($directiveArguments, [$name, $functionArguments]);
            array_push($uses, '$__env', '$__bladeCompiler');
            $uses = implode(',', $uses);

            // Debugging: Cek hasil parsing sebelum dikembalikan
            // dd(compact('name', 'functionArguments', 'uses'));

            return "<?php \$__bladeCompiler = \$__bladeCompiler ?? null; \$loop = null; \$__env->slot('{$name}', function({$functionArguments}) use ({$uses}) { \$loop = (object) \$__env->getLoopStack()[0] ?>";
        });

        Blade::directive('endscope', function () {
            return '<?php }); ?>';
        });
    }
}
