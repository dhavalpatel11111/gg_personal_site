<?php
include 'includes/header.php';

// Handle Mark Read
if (isset($_GET['read'])) {
    $stmt = $pdo->prepare("UPDATE inquiries SET is_read = 1 WHERE id = ?");
    $stmt->execute([(int)$_GET['read']]);
    redirect('inquiries.php?msg=Inquiry marked as read');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    redirect('inquiries.php?msg=Inquiry deleted');
}

$inquiries = $pdo->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetchAll();
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold uppercase tracking-widest">Customer Inquiries</h2>
</div>

<?php if (isset($_GET['msg'])): ?>
<div class="bg-green-50 text-green-600 p-4 mb-6 rounded text-sm"><?php echo sanitize($_GET['msg']); ?></div>
<?php endif; ?>

<div class="bg-white rounded shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50 text-xs uppercase tracking-widest text-gray-500 border-b">
                    <th class="px-6 py-4">Customer Info</th>
                    <th class="px-6 py-4">Message</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                <?php foreach($inquiries as $i): ?>
                <tr class="border-b hover:bg-gray-50 transition <?php echo $i['is_read'] ? 'opacity-60' : 'bg-blue-50/30'; ?>">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900"><?php echo $i['name']; ?></div>
                        <div class="text-xs text-gray-400 mt-1"><?php echo $i['email']; ?></div>
                        <div class="text-xs text-gray-400"><?php echo $i['phone']; ?></div>
                    </td>
                    <td class="px-6 py-4 max-w-xs">
                        <div class="text-gray-600 line-clamp-3 italic">"<?php echo $i['message']; ?>"</div>
                    </td>
                    <td class="px-6 py-4">
                        <?php if($i['is_read']): ?>
                            <span class="text-xs text-gray-400 uppercase font-bold tracking-tighter">Read</span>
                        <?php else: ?>
                            <span class="bg-blue-600 text-white px-2 py-0.5 rounded text-[10px] uppercase font-bold tracking-tighter">New</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                        <?php echo date('d M Y', strtotime($i['created_at'])); ?><br>
                        <span class="text-[10px]"><?php echo date('h:i A', strtotime($i['created_at'])); ?></span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-3">
                            <?php if(!$i['is_read']): ?>
                            <a href="inquiries.php?read=<?php echo $i['id']; ?>" class="text-blue-500 hover:text-blue-700" title="Mark as Read"><i class="fa fa-check-circle"></i></a>
                            <?php endif; ?>
                            <a href="inquiries.php?delete=<?php echo $i['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($inquiries)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 uppercase tracking-widest text-xs">No inquiries found</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
