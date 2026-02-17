import { Routes, Route, Navigate } from 'react-router-dom'
import Layout from '../components/Layout'
import Overview from './Overview'
import PostList from './PostList'
import PageList from './PageList'
import PageLayoutCustomizer from './PageLayoutCustomizer'
import MediaManager from './MediaManager'
import Profile from './Profile'
import MenuManager from './MenuManager'
import Settings from './Settings.tsx'
import ThemeSettings from './ThemeSettings'
import UsersManager from './UsersManager'
import CommentsManager from './CommentsManager'
import PluginsManager from './PluginsManager'
import SiteHealth from './SiteHealth'
import AdvancedSettings from './AdvancedSettings'
import AdminSearch from './AdminSearch'
import TaxonomyManager from './TaxonomyManager'
import ToolsPrivacy from './ToolsPrivacy'

export default function Dashboard() {
    return (
        <Layout>
            <Routes>
                <Route index element={<Overview />} />
                <Route path="index-php" element={<Overview />} />
                <Route path="index.php" element={<Overview />} />
                <Route path="my-sites-php" element={<Overview />} />
                <Route path="my-sites.php" element={<Overview />} />
                <Route path="posts" element={<PostList />} />
                <Route path="posts/:action" element={<PostList />} />
                <Route path="posts/:action/:id" element={<PostList />} />
                <Route path="posts/categories" element={<TaxonomyManager />} />
                <Route path="posts/tags" element={<TaxonomyManager />} />
                <Route path="pages" element={<PageList />} />
                <Route path="pages/:action" element={<PageList />} />
                <Route path="pages/:action/:id" element={<PageList />} />
                <Route path="pages/customize/:pageId" element={<PageLayoutCustomizer />} />
                <Route path="media" element={<MediaManager />} />
                <Route path="upload-php" element={<MediaManager />} />
                <Route path="media-new-php" element={<MediaManager />} />
                <Route path="media-new.php" element={<MediaManager />} />
                <Route path="users" element={<UsersManager />} />
                <Route path="users/new" element={<UsersManager />} />
                <Route path="users-php" element={<UsersManager />} />
                <Route path="users.php" element={<UsersManager />} />
                <Route path="user-new-php" element={<UsersManager />} />
                <Route path="user-new.php" element={<UsersManager />} />
                <Route path="comments" element={<CommentsManager />} />
                <Route path="plugins" element={<PluginsManager />} />
                <Route path="site-health" element={<SiteHealth />} />
                <Route path="update-core-php" element={<SiteHealth />} />
                <Route path="advanced-settings" element={<AdvancedSettings />} />
                <Route path="search" element={<AdminSearch />} />
                <Route path="tools" element={<ToolsPrivacy />} />
                <Route path="tools-php" element={<ToolsPrivacy />} />
                <Route path="export-personal-data-php" element={<ToolsPrivacy />} />
                <Route path="erase-personal-data-php" element={<ToolsPrivacy />} />
                <Route path="profile" element={<Profile />} />
                <Route path="menus" element={<MenuManager />} />
                <Route path="themes" element={<ThemeSettings />} />
                <Route path="customize" element={<ThemeSettings />} />
                <Route path="customize-php*" element={<ThemeSettings />} />
                <Route path="customize.php*" element={<ThemeSettings />} />
                <Route path="site-editor-php" element={<ThemeSettings />} />
                <Route path="site-editor.php" element={<ThemeSettings />} />
                <Route path="widgets" element={<ThemeSettings />} />
                <Route path="settings" element={<Settings />} />
                <Route path="settings/:section" element={<Settings />} />
                <Route path="options-writing-php" element={<Settings />} />
                <Route path="options-reading-php" element={<Settings />} />
                <Route path="options-media-php" element={<Settings />} />
                <Route path="options-discussion-php" element={<Settings />} />
                <Route path="options-permalink-php" element={<Settings />} />
                <Route path="*" element={<Navigate to="/dashboard" replace />} />
            </Routes>
        </Layout>
    )
}
